<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'is_subscribed'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_subscribed' => 'boolean',
        ];
    }

    /**
     * Get the pain points reserved by this user.
     */
    public function painPoints(): HasMany
    {
        return $this->hasMany(PainPoint::class, 'user_id')->withoutGlobalScope('available');
    }

    /**
     * Get the MVP plans owned by this user.
     */
    public function mvpPlans(): HasMany
    {
        return $this->hasMany(MvpPlan::class, 'user_id');
    }

    /**
     * Get the subscriptions for this user.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'user_id');
    }

    /**
     * Get the active subscription.
     */
    public function activeSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class, 'user_id')
            ->where('status', 'active')
            ->where('expires_at', '>', now());
    }

    /**
     * Get the AI usage logs for this user.
     */
    public function aiUsageLogs(): HasMany
    {
        return $this->hasMany(AiUsageLog::class, 'user_id');
    }

    /**
     * Get the feedback logs for this user.
     */
    public function feedbackLogs(): HasMany
    {
        return $this->hasMany(FeedbackLog::class, 'user_id');
    }

    /**
     * Check if user has an active subscription.
     */
    public function isSubscribed(): bool
    {
        return $this->is_subscribed || ($this->activeSubscription !== null && $this->activeSubscription->expires_at > now());
    }

    /**
     * Obtener los límites del plan actual del usuario.
     */
    public function getPlanLimits(): array
    {
        // 1. Si tiene una suscripción activa y un plan asociado en DB
        if ($this->activeSubscription && $this->activeSubscription->plan) {
            return [
                'reservations' => $this->activeSubscription->plan->reservation_limit,
                'mvps' => $this->activeSubscription->plan->credit_limit,
            ];
        }

        // 2. Si el flag is_subscribed es true (Legacy/Fallback para plan PRO)
        if ($this->is_subscribed) {
            return [
                'reservations' => 3,
                'mvps' => 5,
            ];
        }

        // 3. Plan Free por defecto
        return [
            'reservations' => 0,
            'mvps' => 0,
        ];
    }

    /**
     * Check if user can reserve more pain points.
     */
    public function canReservePainPoint(): bool
    {
        $limit = $this->getPlanLimits()['reservations'];

        if ($limit === 0) {
            return false;
        }

        return $this->painPoints()
            ->where('is_reserved', true)
            ->count() < $limit;
    }

    /**
     * Check if user can generate more MVP plans this month.
     */
    public function canGenerateMvpPlan(): bool
    {
        $limit = $this->getPlanLimits()['mvps'];

        if ($limit === 0) {
            return false;
        }

        $currentMonth = now()->startOfMonth();

        return $this->mvpPlans()
            ->where('created_at', '>=', $currentMonth)
            ->count() < $limit;
    }
}
