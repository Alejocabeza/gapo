<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['raw_text', 'source', 'score_v', 'is_reserved', 'user_id'])]
class PainPoint extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'content_hash',
        'raw_text',
        'source',
        'score_v',
        'is_reserved',
        'user_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'score_v' => 'float',
            'is_reserved' => 'boolean',
        ];
    }

    /**
     * Boot the model.
     */
    protected static function boot(): void
    {
        parent::boot();

        // Global Scope: Solo mostrar dolencias disponibles (sin usuario asignado) en el feed público
        static::addGlobalScope('available', function ($builder) {
            $builder->whereNull('user_id');
        });

        // Auto-generate content hash before creating
        static::creating(function (PainPoint $painPoint) {
            if (! $painPoint->content_hash) {
                $normalizedText = strtolower(trim($painPoint->raw_text));
                $painPoint->content_hash = hash('sha256', $normalizedText);
            }
        });
    }

    /**
     * Get the user that reserved this pain point.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get the MVP plans for this pain point.
     */
    public function mvpPlans(): HasMany
    {
        return $this->hasMany(MvpPlan::class, 'pain_point_id');
    }

    /**
     * Get the feedback logs for this pain point.
     */
    public function feedbackLogs(): HasMany
    {
        return $this->hasMany(FeedbackLog::class, 'pain_point_id');
    }

    /**
     * Scope to get only available (non-reserved) pain points.
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_reserved', false)->whereNull('user_id');
    }

    /**
     * Scope to get reserved pain points.
     */
    public function scopeReserved($query)
    {
        return $query->where('is_reserved', true)->whereNotNull('user_id');
    }

    /**
     * Scope to filter by source.
     */
    public function scopeFromSource($query, string $source)
    {
        return $query->where('source', $source);
    }

    /**
     * Scope to get all pain points (including reserved).
     * Used for admin views.
     */
    public function scopeAllPainPoints($query)
    {
        return $query;
    }

    /**
     * Check if this pain point is available for reservation.
     */
    public function isAvailable(): bool
    {
        return ! $this->is_reserved && $this->user_id === null;
    }

    /**
     * Calculate the viability score.
     * V = (F * 0.5) + (D * 0.3) + (S * 0.2)
     */
    public function calculateViabilityScore(int $frequency, int $difficulty, int $sentiment): float
    {
        $score = ($frequency * 0.5) + ($difficulty * 0.3) + ($sentiment * 0.2);

        return round($score, 2);
    }
}
