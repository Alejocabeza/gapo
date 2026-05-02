<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['pain_point_id', 'user_id', 'plan_content', 'status'])]
class MvpPlan extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'pending';

    public const STATUS_GENERATING = 'generating';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'pain_point_id',
        'user_id',
        'plan_content',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'plan_content' => 'array',
        ];
    }

    /**
     * Get the pain point associated with this plan.
     */
    public function painPoint(): BelongsTo
    {
        return $this->belongsTo(PainPoint::class, 'pain_point_id')->withoutGlobalScope('available');
    }

    /**
     * Get the user that owns this plan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Check if plan generation is complete.
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Get the vision overview from plan content.
     */
    public function getVisionAttribute(): ?string
    {
        return $this->plan_content['vision']['overview'] ?? null;
    }

    /**
     * Get the functionalities from plan content.
     */
    public function getFunctionalitiesAttribute(): array
    {
        return $this->plan_content['functionalities'] ?? [];
    }

    /**
     * Get the architecture diagram (Mermaid.js) from plan content.
     */
    public function getArchitectureDiagramAttribute(): ?string
    {
        return $this->plan_content['architecture']['mermaid_diagram'] ?? null;
    }

    /**
     * Get the recommended stack from plan content.
     */
    public function getRecommendedStackAttribute(): array
    {
        return $this->plan_content['architecture']['recommended_stack'] ?? [];
    }
}
