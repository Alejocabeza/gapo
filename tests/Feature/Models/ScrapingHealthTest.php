<?php

use App\Models\ScrapingHealth;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('ScrapingHealth Model (Circuit Breaker)', function () {
    beforeEach(function () {
        $this->health = ScrapingHealth::create([
            'source' => 'reddit',
            'failure_count' => 0,
        ]);
    });

    it('can create a health record', function () {
        expect($this->health->id)->toBeInt();
        expect($this->health->source)->toBe('reddit');
        expect($this->health->failure_count)->toBe(0);
    });

    describe('is_paused method', function () {
        it('returns false when not paused', function () {
            expect($this->health->isPaused())->toBeFalse();
        });

        it('returns true when paused', function () {
            $this->health->update([
                'is_paused_until' => now()->addHours(1),
            ]);

            expect($this->health->isPaused())->toBeTrue();
        });

        it('returns false when pause time has passed', function () {
            $this->health->update([
                'is_paused_until' => now()->subHour(),
            ]);

            expect($this->health->isPaused())->toBeFalse();
        });
    });

    describe('record_failure method', function () {
        it('increments failure count', function () {
            $this->health->recordFailure();

            expect($this->health->failure_count)->toBe(1);
        });

        it('sets last_failure_at', function () {
            $this->health->recordFailure();

            expect($this->health->last_failure_at)->not->toBeNull();
        });

        it('pauses after 3 consecutive failures', function () {
            // First failure
            $this->health->recordFailure();
            expect($this->health->isPaused())->toBeFalse();

            // Second failure
            $this->health->recordFailure();
            expect($this->health->isPaused())->toBeFalse();

            // Third failure - should pause
            $this->health->recordFailure();
            expect($this->health->isPaused())->toBeTrue();
        });

        it('sets pause duration to 6 hours', function () {
            $this->health->recordFailure();
            $this->health->recordFailure();
            $this->health->recordFailure();

            $remainingMinutes = $this->health->getRemainingPauseMinutes();

            expect($remainingMinutes)->toBeGreaterThan(350); // ~6 hours
            expect($remainingMinutes)->toBeLessThanOrEqual(360);
        });
    });

    describe('record_success method', function () {
        it('resets failure count to zero', function () {
            $this->health->update(['failure_count' => 2]);
            $this->health->recordSuccess();

            expect($this->health->failure_count)->toBe(0);
        });

        it('clears pause time', function () {
            $this->health->update([
                'is_paused_until' => now()->addHours(1),
                'failure_count' => 3,
            ]);

            $this->health->recordSuccess();

            expect($this->health->is_paused_until)->toBeNull();
        });

        it('sets last_success_at', function () {
            $this->health->recordSuccess();

            expect($this->health->last_success_at)->not->toBeNull();
        });
    });

    describe('get_remaining_pause_minutes method', function () {
        it('returns null when not paused', function () {
            expect($this->health->getRemainingPauseMinutes())->toBeNull();
        });

        it('returns minutes remaining when paused', function () {
            $this->health->update([
                'is_paused_until' => now()->addMinutes(30),
            ]);

            $minutes = $this->health->getRemainingPauseMinutes();

            expect($minutes)->toBeGreaterThan(25);
            expect($minutes)->toBeLessThanOrEqual(35);
        });
    });

    describe('constants', function () {
        it('has correct max failures constant', function () {
            expect(ScrapingHealth::MAX_FAILURES_BEFORE_PAUSE)->toBe(3);
        });

        it('has correct pause duration constant', function () {
            expect(ScrapingHealth::PAUSE_DURATION_HOURS)->toBe(6);
        });
    });
});
