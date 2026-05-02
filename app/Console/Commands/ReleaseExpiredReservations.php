<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

#[Signature('app:release-expired-reservations')]
#[Description('Libera las dolencias reservadas por usuarios con suscripciones vencidas (periodo de gracia de 3 días agotado).')]
class ReleaseExpiredReservations extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando proceso de liberación automática...');

        // 1. Encontrar suscripciones en 'past_due' que vencieron hace más de 3 días (estamos en el 4º día)
        $expiredSubscriptions = Subscription::where('status', Subscription::STATUS_PAST_DUE)
            ->where('expires_at', '<=', now()->subDays(4))
            ->get();

        if ($expiredSubscriptions->isEmpty()) {
            $this->info('No hay suscripciones vencidas que procesar.');
            return;
        }

        $this->info("Procesando {$expiredSubscriptions->count()} suscripciones vencidas.");

        foreach ($expiredSubscriptions as $subscription) {
            DB::transaction(function () use ($subscription) {
                // Liberar las dolencias reservadas por el usuario
                $painPoints = PainPoint::withoutGlobalScope('available')
                    ->where('user_id', $subscription->user_id)
                    ->where('is_reserved', true)
                    ->get();

                foreach ($painPoints as $painPoint) {
                    $painPoint->update([
                        'is_reserved' => false,
                        'user_id' => null,
                    ]);

                    // Soft delete de los planes MVP asociados
                    $mvpPlans = MvpPlan::where('pain_point_id', $painPoint->id)->get();
                    foreach ($mvpPlans as $mvpPlan) {
                        $mvpPlan->delete();
                    }
                }

                // Marcar suscripción como definitivamente cancelada o expirada
                $subscription->update(['status' => Subscription::STATUS_CANCELLED]);

                Log::info('Released pain points due to expired grace period', [
                    'user_id' => $subscription->user_id,
                    'count' => $painPoints->count(),
                ]);
            });
        }

        $this->info('Proceso de liberación completado con éxito.');
    }
}
