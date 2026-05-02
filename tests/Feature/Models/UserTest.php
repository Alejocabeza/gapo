<?php

use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create(['is_subscribed' => true]);
});

describe('User Model', function () {
    it('can create a user', function () {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        expect($user->id)->toBeInt();
        expect($user->name)->toBe('Test User');
    });

    it('has is_subscribed default to false', function () {
        $user = User::factory()->create();

        expect($user->is_subscribed)->toBeFalse();
    });

    describe('relationships', function () {
        beforeEach(function () {
            // Create reserved pain points
            PainPoint::factory()->count(2)->create([
                'user_id' => $this->user->id,
                'is_reserved' => true,
            ]);

            // Create one more reserved (total: 3)
            PainPoint::factory()->create([
                'user_id' => $this->user->id,
                'is_reserved' => true,
            ]);

            // Create available pain point (not reserved)
            PainPoint::factory()->create([
                'user_id' => null,
                'is_reserved' => false,
            ]);
        });

        it('has many pain points', function () {
            expect($this->user->painPoints->count())->toBe(3);
        });

        it('has many mvp plans', function () {
            MvpPlan::factory()->count(2)->create([
                'user_id' => $this->user->id,
            ]);

            expect($this->user->mvpPlans->count())->toBe(2);
        });

        it('has many subscriptions', function () {
            Subscription::factory()->count(2)->create([
                'user_id' => $this->user->id,
            ]);

            expect($this->user->subscriptions->count())->toBe(2);
        });
    });

    describe('business logic methods', function () {
        describe('can_reserve_pain_point', function () {
            it('returns true when user has less than 3 reservations', function () {
                PainPoint::factory()->count(2)->create([
                    'user_id' => $this->user->id,
                    'is_reserved' => true,
                ]);

                expect($this->user->canReservePainPoint())->toBeTrue();
            });

            it('returns false when user has 3 or more reservations', function () {
                PainPoint::factory()->count(3)->create([
                    'user_id' => $this->user->id,
                    'is_reserved' => true,
                ]);

                expect($this->user->canReservePainPoint())->toBeFalse();
            });
        });

        describe('can_generate_mvp_plan', function () {
            it('returns true when user has less than 5 plans this month', function () {
                MvpPlan::factory()->count(4)->create([
                    'user_id' => $this->user->id,
                    'created_at' => now(),
                ]);

                expect($this->user->canGenerateMvpPlan())->toBeTrue();
            });

            it('returns false when user has 5 or more plans this month', function () {
                MvpPlan::factory()->count(5)->create([
                    'user_id' => $this->user->id,
                    'created_at' => now(),
                ]);

                expect($this->user->canGenerateMvpPlan())->toBeFalse();
            });

            it('counts only current month plans', function () {
                // 5 plans last month
                MvpPlan::factory()->count(5)->create([
                    'user_id' => $this->user->id,
                    'created_at' => now()->subMonth(),
                ]);

                // Should be able to create new plans this month
                expect($this->user->canGenerateMvpPlan())->toBeTrue();
            });
        });

        describe('is_subscribed', function () {
            it('returns false when user has no active subscription', function () {
                $freeUser = User::factory()->create(['is_subscribed' => false]);
                expect($freeUser->isSubscribed())->toBeFalse();
            });

            it('returns true when user has active subscription', function () {
                $subscription = Subscription::factory()->create([
                    'user_id' => $this->user->id,
                    'status' => 'active',
                    'expires_at' => now()->addMonth(),
                ]);

                $this->user->refresh();

                expect($this->user->isSubscribed())->toBeTrue();
            });

            it('returns false when active subscription is expired', function () {
                $freeUser = User::factory()->create(['is_subscribed' => false]);
                $subscription = Subscription::factory()->create([
                    'user_id' => $freeUser->id,
                    'status' => 'active',
                    'expires_at' => now()->subDay(),
                ]);

                $freeUser->refresh();

                expect($freeUser->isSubscribed())->toBeFalse();
            });
        });
    });
});
