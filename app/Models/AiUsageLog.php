<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'action_type', 'credits_consumed', 'model_used'])]
class AiUsageLog extends Model
{
    use HasFactory;

    public const ACTION_MVP_GENERATION = 'mvp_generation';

    public const ACTION_VIABILITY_SCORING = 'viability_scoring';

    public const ACTION_TEXT_NORMALIZATION = 'text_normalization';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'action_type',
        'credits_consumed',
        'model_used',
    ];

    /**
     * Get the user that owns this log.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope to filter by action type.
     */
    public function scopeByAction($query, string $actionType)
    {
        return $query->where('action_type', $actionType);
    }

    /**
     * Scope to get logs from current month.
     */
    public function scopeThisMonth($query)
    {
        return $query->where('created_at', '>=', now()->startOfMonth());
    }
}
