<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'plan_id', 'stripe_subscription_id', 'paypal_subscription_id', 'status', 'expires_at', 'trial_ends_at'])]
class Subscription extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_PAST_DUE = 'past_due';

    public const STATUS_CANCELLED = 'cancelled';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'plan_id',
        'stripe_subscription_id',
        'paypal_subscription_id',
        'status',
        'expires_at',
        'trial_ends_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'trial_ends_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns this subscription.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the plan associated with this subscription.
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'plan_id');
    }

    /**
     * Check if the subscription is active.
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE && $this->expires_at > now();
    }

    /**
     * Check if the subscription has expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at <= now();
    }

    /**
     * Check if the subscription is in grace period (3 days after failed payment).
     */
    public function isInGracePeriod(): bool
    {
        if ($this->status !== self::STATUS_PAST_DUE) {
            return false;
        }

        $gracePeriodEnd = $this->expires_at->copy()->addDays(3);

        return now()->lessThanOrEqualTo($gracePeriodEnd);
    }

    /**
     * Check if the subscription should be released (4th day after failed payment).
     */
    public function shouldBeReleased(): bool
    {
        if ($this->status !== self::STATUS_PAST_DUE) {
            return false;
        }

        $releaseDate = $this->expires_at->copy()->addDays(4);

        return now()->greaterThanOrEqualTo($releaseDate);
    }
}
