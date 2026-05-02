<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    /**
     * GET /api/plans - Listar planes disponibles
     */
    public function plans(): JsonResponse
    {
        $plans = Plan::active()->orderBy('price')->get();

        return response()->json([
            'data' => $plans,
        ]);
    }

    /**
     * POST /api/subscriptions - Crear suscripción (initiate checkout)
     */
    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'payment_method' => 'required|in:stripe,paypal,cryptomus',
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);

        // Verificar si ya tiene suscripción activa
        $existingSubscription = $user->subscriptions()
            ->where('status', Subscription::STATUS_ACTIVE)
            ->where('expires_at', '>', now())
            ->first();

        if ($existingSubscription) {
            return response()->json([
                'message' => 'You already have an active subscription',
            ], 422);
        }

        // Crear suscripción pendiente
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => Subscription::STATUS_PENDING,
            'expires_at' => now()->addDays(3), // Período de gracia de 3 días
        ]);

        // Aquí se iniciaría el checkout con el payment provider
        // Por ahora retornamos la suscripción creada
        Log::info('Subscription created', [
            'subscription_id' => $subscription->id,
            'user_id' => $user->id,
            'plan_id' => $plan->id,
        ]);

        return response()->json([
            'message' => 'Subscription created. Complete payment to activate.',
            'data' => $subscription,
            'checkout_url' => $this->generateCheckoutUrl($subscription, $plan, $validated['payment_method']),
        ]);
    }

    /**
     * POST /api/webhooks/stripe - Webhook de Stripe
     */
    public function handleStripeWebhook(Request $request): JsonResponse
    {
        $payload = $request->all();
        $eventType = $payload['type'] ?? '';
        $data = $payload['data']['object'] ?? [];

        Log::info('Stripe webhook received', [
            'type' => $eventType,
            'subscription_id' => $data['subscription'] ?? null,
        ]);

        switch ($eventType) {
            case 'customer.subscription.created':
            case 'customer.subscription.updated':
                $this->handleStripeSubscriptionUpdate($data);
                break;

            case 'customer.subscription.deleted':
                $this->handleStripeSubscriptionCancelled($data);
                break;

            case 'invoice.payment_failed':
                $this->handleStripePaymentFailed($data);
                break;
        }

        return response()->json(['received' => true]);
    }

    /**
     * POST /api/webhooks/paypal - Webhook de PayPal
     */
    public function handlePayPalWebhook(Request $request): JsonResponse
    {
        $payload = $request->all();
        $eventType = $payload['event_type'] ?? '';

        Log::info('PayPal webhook received', [
            'type' => $eventType,
        ]);

        // Validar firma del webhook
        if (! $this->validatePayPalSignature($request)) {
            Log::warning('Invalid PayPal webhook signature');

            return response()->json(['message' => 'Invalid signature'], 401);
        }

        switch ($eventType) {
            case 'BILLING.SUBSCRIPTION.CREATED':
            case 'BILLING.SUBSCRIPTION.UPDATED':
                $this->handlePayPalSubscriptionUpdate($payload);
                break;

            case 'BILLING.SUBSCRIPTION.CANCELLED':
                $this->handlePayPalSubscriptionCancelled($payload);
                break;

            case 'PAYMENT.PAYOUT':
                $this->handlePayPalPaymentFailed($payload);
                break;
        }

        return response()->json(['received' => true]);
    }

    /**
     * POST /api/webhooks/cryptomus - Webhook de Cryptomus
     */
    public function handleCryptomusWebhook(Request $request): JsonResponse
    {
        $payload = $request->all();

        // Validar firma del webhook
        if (! $this->validateCryptomusSignature($request)) {
            Log::warning('Invalid Cryptomus webhook signature');

            return response()->json(['message' => 'Invalid signature'], 401);
        }

        Log::info('Cryptomus webhook received', $payload);

        $event = $payload['event'] ?? '';

        switch ($event) {
            case 'payment':
                $this->handleCryptomusPayment($payload);
                break;
        }

        return response()->json(['received' => true]);
    }

    /**
     * GET /api/subscriptions/my - Mi suscripción actual
     */
    public function mySubscription(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $subscription = $user->subscriptions()
            ->with('plan')
            ->where('status', Subscription::STATUS_ACTIVE)
            ->where('expires_at', '>', now())
            ->first();

        if (! $subscription) {
            return response()->json([
                'data' => null,
                'message' => 'No active subscription',
            ]);
        }

        return response()->json([
            'data' => $subscription,
        ]);
    }

    // ==================== Métodos privados ====================

    protected function generateCheckoutUrl(Subscription $subscription, Plan $plan, string $method): string
    {
        // Placeholder - generar URL de checkout según el método de pago
        return match ($method) {
            'stripe' => "https://checkout.stripe.com/pay/{$subscription->id}",
            'paypal' => "https://www.paypal.com/checkoutnow?token={$subscription->id}",
            'cryptomus' => "https://cryptomus.com/pay/{$subscription->id}",
            default => '',
        };
    }

    protected function handleStripeSubscriptionUpdate(array $data): void
    {
        $stripeSubscriptionId = $data['subscription'] ?? null;

        if (! $stripeSubscriptionId) {
            return;
        }

        $subscription = Subscription::where('stripe_subscription_id', $stripeSubscriptionId)->first();

        if ($subscription) {
            $subscription->update([
                'status' => Subscription::STATUS_ACTIVE,
                'expires_at' => now()->addDays(30),
            ]);

            // Actualizar campo is_subscribed en User
            $subscription->user->update(['is_subscribed' => true]);

            Log::info('Subscription activated via Stripe', [
                'subscription_id' => $subscription->id,
            ]);
        }
    }

    protected function handleStripeSubscriptionCancelled(array $data): void
    {
        $stripeSubscriptionId = $data['subscription'] ?? null;

        $subscription = Subscription::where('stripe_subscription_id', $stripeSubscriptionId)->first();

        if ($subscription) {
            $subscription->update(['status' => Subscription::STATUS_CANCELLED]);
            $subscription->user->update(['is_subscribed' => false]);

            Log::info('Subscription cancelled via Stripe', [
                'subscription_id' => $subscription->id,
            ]);
        }
    }

    protected function handleStripePaymentFailed(array $data): void
    {
        $stripeSubscriptionId = $data['subscription'] ?? null;

        $subscription = Subscription::where('stripe_subscription_id', $stripeSubscriptionId)->first();

        if ($subscription) {
            $subscription->update(['status' => Subscription::STATUS_PAST_DUE]);
            // El período de gracia se maneja en processGracePeriodReleases()

            Log::warning('Payment failed via Stripe', [
                'subscription_id' => $subscription->id,
            ]);
        }
    }

    protected function handlePayPalSubscriptionUpdate(array $payload): void
    {
        $paypalSubscriptionId = $payload['resource']['id'] ?? null;

        $subscription = Subscription::where('paypal_subscription_id', $paypalSubscriptionId)->first();

        if ($subscription) {
            $subscription->update([
                'status' => Subscription::STATUS_ACTIVE,
                'expires_at' => now()->addDays(30),
            ]);

            $subscription->user->update(['is_subscribed' => true]);
        }
    }

    protected function handlePayPalSubscriptionCancelled(array $payload): void
    {
        $paypalSubscriptionId = $payload['resource']['id'] ?? null;

        $subscription = Subscription::where('paypal_subscription_id', $paypalSubscriptionId)->first();

        if ($subscription) {
            $subscription->update(['status' => Subscription::STATUS_CANCELLED]);
            $subscription->user->update(['is_subscribed' => false]);
        }
    }

    protected function handlePayPalPaymentFailed(array $payload): void
    {
        $paypalSubscriptionId = $payload['resource']['id'] ?? null;

        $subscription = Subscription::where('paypal_subscription_id', $paypalSubscriptionId)->first();

        if ($subscription) {
            $subscription->update(['status' => Subscription::STATUS_PAST_DUE]);
        }
    }

    protected function handleCryptomusPayment(array $payload): void
    {
        $orderId = $payload['order_id'] ?? null;
        $status = $payload['status'] ?? null;

        $subscription = Subscription::find($orderId);

        if ($subscription) {
            if ($status === 'paid' || $status === 'paid_over') {
                $subscription->update([
                    'status' => Subscription::STATUS_ACTIVE,
                    'expires_at' => now()->addDays(30),
                ]);

                $subscription->user->update(['is_subscribed' => true]);

                Log::info('Payment received and verified via Cryptomus', [
                    'subscription_id' => $subscription->id,
                    'status' => $status,
                ]);
            } elseif ($status === 'cancel' || $status === 'fail' || $status === 'system_fail') {
                $subscription->update(['status' => Subscription::STATUS_CANCELLED]);
                Log::warning('Cryptomus payment failed or cancelled', [
                    'subscription_id' => $subscription->id,
                    'status' => $status,
                ]);
            }
        }
    }

    protected function validatePayPalSignature(Request $request): bool
    {
        // Implementar validación de firma PayPal
        // https://developer.paypal.com/api/webhooks/verify-webhooks/
        return true; // Placeholder
    }

    protected function validateCryptomusSignature(Request $request): bool
    {
        $payload = $request->getContent();
        $sign = $request->header('sign');

        if (! $sign) {
            return false;
        }

        $apiKey = config('services.cryptomus.api_key', env('CRYPTOMUS_API_KEY'));

        if (! $apiKey) {
            Log::error('Cryptomus API Key not configured');
            return false;
        }

        $calculatedSign = md5(base64_encode($payload).$apiKey);

        return hash_equals($sign, $calculatedSign);
    }
}
