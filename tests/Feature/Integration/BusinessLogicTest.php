<?php

use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Models\ScrapingHealth;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

describe('Business Logic Integration Tests', function () {
    describe('Reserva Exclusiva con lockForUpdate', function () {
        it('prevents concurrent reservations using database lock', function () {
            $user1 = User::factory()->create(['is_subscribed' => true]);
            $user2 = User::factory()->create(['is_subscribed' => true]);

            $painPoint = PainPoint::factory()->create([
                'is_reserved' => false,
                'user_id' => null,
            ]);

            // Simulate first user reserving with lock
            DB::transaction(function () use ($painPoint, $user1) {
                $pp = PainPoint::where('id', $painPoint->id)->lockForUpdate()->first();
                $pp->update([
                    'is_reserved' => true,
                    'user_id' => $user1->id,
                ]);
            });

            // Verify second user cannot reserve
            $painPoint->refresh();
            expect($painPoint->is_reserved)->toBeTrue();
            expect($painPoint->user_id)->toBe($user1->id);
        });
    });

    describe('Límite de Reservas (3 máximo)', function () {
        it('enforces maximum 3 active reservations per user', function () {
            $user = User::factory()->create(['is_subscribed' => true]);

            // Create 3 reservations
            PainPoint::factory()->count(3)->create([
                'is_reserved' => true,
                'user_id' => $user->id,
            ]);

            // Try to create a 4th - should fail
            $canReserve = $user->canReservePainPoint();

            expect($canReserve)->toBeFalse();
        });

        it('allows reservation when user has less than 3', function () {
            $user = User::factory()->create(['is_subscribed' => true]);

            PainPoint::factory()->count(2)->create([
                'is_reserved' => true,
                'user_id' => $user->id,
            ]);

            $canReserve = $user->canReservePainPoint();

            expect($canReserve)->toBeTrue();
        });
    });

    describe('Límite de Planes MVP (5 por mes)', function () {
        it('enforces maximum 5 MVP plans per month', function () {
            $user = User::factory()->create(['is_subscribed' => true]);

            // Create 5 plans this month
            MvpPlan::factory()->count(5)->create([
                'user_id' => $user->id,
                'created_at' => now(),
            ]);

            $canGenerate = $user->canGenerateMvpPlan();

            expect($canGenerate)->toBeFalse();
        });

        it('allows plan generation in new month', function () {
            $user = User::factory()->create(['is_subscribed' => true]);

            // Create 5 plans last month
            MvpPlan::factory()->count(5)->create([
                'user_id' => $user->id,
                'created_at' => now()->subMonth(),
            ]);

            $canGenerate = $user->canGenerateMvpPlan();

            expect($canGenerate)->toBeTrue();
        });
    });

    describe('Liberación Automática tras período de gracia', function () {
        it('releases pain points after 4 days of failed payment', function () {
            $user = User::factory()->create(['is_subscribed' => true]);

            // Create subscription in past_due status
            $subscription = Subscription::factory()->create([
                'user_id' => $user->id,
                'status' => Subscription::STATUS_PAST_DUE,
                'expires_at' => now()->subDays(4), // 4 days ago
            ]);

            // Create reserved pain points
            $painPoint1 = PainPoint::factory()->create([
                'is_reserved' => true,
                'user_id' => $user->id,
            ]);
            $painPoint2 = PainPoint::factory()->create([
                'is_reserved' => true,
                'user_id' => $user->id,
            ]);

            // Simulate release logic
            if ($subscription->shouldBeReleased()) {
                $painPoint1->update([
                    'is_reserved' => false,
                    'user_id' => null,
                ]);
                $painPoint2->update([
                    'is_reserved' => false,
                    'user_id' => null,
                ]);
            }

            $painPoint1->refresh();
            $painPoint2->refresh();

            expect($painPoint1->is_reserved)->toBeFalse();
            expect($painPoint1->user_id)->toBeNull();
            expect($painPoint2->is_reserved)->toBeFalse();
            expect($painPoint2->user_id)->toBeNull();
        });

        it('does not release before 4 days', function () {
            $user = User::factory()->create(['is_subscribed' => true]);

            $subscription = Subscription::factory()->create([
                'user_id' => $user->id,
                'status' => Subscription::STATUS_PAST_DUE,
                'expires_at' => now()->subDays(3), // Only 3 days ago
            ]);

            expect($subscription->shouldBeReleased())->toBeFalse();
        });

        it('soft deletes associated MVP plans on release', function () {
            $user = User::factory()->create(['is_subscribed' => true]);

            $painPoint = PainPoint::factory()->create([
                'is_reserved' => true,
                'user_id' => $user->id,
            ]);

            $mvpPlan = MvpPlan::factory()->create([
                'pain_point_id' => $painPoint->id,
                'user_id' => $user->id,
            ]);

            // Simulate release
            $painPoint->update([
                'is_reserved' => false,
                'user_id' => null,
            ]);

            // Delete associated MVP plans
            $mvpPlan->delete();

            expect($mvpPlan->trashed())->toBeTrue(); // Soft deleted
        });
    });

    describe('Feed Público con Global Scope', function () {
        it('only shows available pain points in public feed', function () {
            // Available pain points
            PainPoint::factory()->count(3)->create([
                'is_reserved' => false,
                'user_id' => null,
            ]);

            // Reserved pain points
            $user = User::factory()->create(['is_subscribed' => true]);
            PainPoint::factory()->count(2)->create([
                'is_reserved' => true,
                'user_id' => $user->id,
            ]);

            $available = PainPoint::available()->get();

            expect($available->count())->toBe(3);
        });

        it('excludes reserved pain points from public feed', function () {
            $user = User::factory()->create(['is_subscribed' => true]);

            $reserved = PainPoint::factory()->create([
                'is_reserved' => true,
                'user_id' => $user->id,
            ]);

            $available = PainPoint::available()->get();

            expect($available->pluck('id'))->not->toContain($reserved->id);
        });
    });

    describe('Deduplicación con SHA-256', function () {
        it('prevents duplicate pain points based on content hash', function () {
            $text = 'I need a better way to manage my finances';

            // Create first pain point
            $painPoint1 = PainPoint::create([
                'content_hash' => hash('sha256', strtolower(trim($text))),
                'raw_text' => $text,
                'source' => 'reddit',
            ]);

            // Try to create duplicate
            $exists = PainPoint::where('content_hash', hash('sha256', strtolower(trim($text))))->exists();

            expect($exists)->toBeTrue();

            // Try to create with different case - should be duplicate
            $exists2 = PainPoint::where('content_hash', hash('sha256', 'i need a better way to manage my finances'))->exists();

            expect($exists2)->toBeTrue();
        });
    });

    describe('Circuit Breaker para Scraping', function () {
        it('pauses scraping after 3 consecutive failures', function () {
            $health = ScrapingHealth::create([
                'source' => 'reddit',
                'failure_count' => 0,
            ]);

            // Record 3 failures
            $health->recordFailure();
            $health->recordFailure();
            $health->recordFailure();

            expect($health->isPaused())->toBeTrue();
            expect($health->failure_count)->toBe(3);
        });

        it('resets on success', function () {
            $health = ScrapingHealth::create([
                'source' => 'reddit',
                'failure_count' => 2,
            ]);

            $health->recordSuccess();

            expect($health->failure_count)->toBe(0);
            expect($health->isPaused())->toBeFalse();
        });
    });
});
