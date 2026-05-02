<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['source', 'failure_count', 'is_paused_until', 'last_success_at', 'last_failure_at'])]
class ScrapingHealth extends Model
{
    use HasFactory;

    public const MAX_FAILURES_BEFORE_PAUSE = 3;

    public const PAUSE_DURATION_HOURS = 6;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'source',
        'failure_count',
        'is_paused_until',
        'last_success_at',
        'last_failure_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_paused_until' => 'datetime',
            'last_success_at' => 'datetime',
            'last_failure_at' => 'datetime',
        ];
    }

    /**
     * Check if the scraper is currently paused.
     */
    public function isPaused(): bool
    {
        return $this->is_paused_until !== null && $this->is_paused_until > now();
    }

    /**
     * Record a failure and check if should pause.
     */
    public function recordFailure(): bool
    {
        $this->failure_count++;
        $this->last_failure_at = now();

        if ($this->failure_count >= self::MAX_FAILURES_BEFORE_PAUSE) {
            $this->is_paused_until = now()->addHours(self::PAUSE_DURATION_HOURS);
            $this->save();

            return true;
        }

        $this->save();

        return false;
    }

    /**
     * Record a success and reset failure count.
     */
    public function recordSuccess(): void
    {
        $this->failure_count = 0;
        $this->is_paused_until = null;
        $this->last_success_at = now();
        $this->save();
    }

    /**
     * Get remaining pause time in minutes.
     */
    public function getRemainingPauseMinutes(): ?int
    {
        if (! $this->isPaused()) {
            return null;
        }

        return now()->diffInMinutes($this->is_paused_until);
    }
}
