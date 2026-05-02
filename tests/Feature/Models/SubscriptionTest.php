<?php

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->plan = Plan::factory()->create();
});

describe('Subscription Model', function () {
    it('can create a subscription', function () {
        $subscription = Subscription::create([
            'user_id' => $this->user->id,
            'plan_id' => $this->plan->id,
            'status' => Subscription::STATUS_PENDING,
            'expires_at' => now()->addDays(30),
        ]);

        expect($subscription->id)->toBeInt();
        expect($subscription->status)->toBe(Subscription::STATUS_PENDING);
    });

    describe('status constants', function () {
        it('has correct status constants', function () {
            expect(Subscription::STATUS_PENDING)->toBe('pending');
            expect(Subscription::STATUS_ACTIVE)->toBe('active');
            expect(Subscription::STATUS_PAST_DUE)->toBe('past_due');
            expect(Subscription::STATUS_CANCELLED)->toBe('cancelled');
        });
    });

    describe('relationships', function () {
        it('belongs to user', function () {
            $subscription = Subscription::factory()->create([
                'user_id' => $this->user->id,
            ]);

            expect($subscription->user->id)->toBe($this->user->id);
        });

        it('belongs to plan', function () {
            $subscription = Subscription::factory()->create([
                'plan_id' => $this->plan->id,
            ]);

            expect($subscription->plan->id)->toBe($this->plan->id);
        });
    });

    describe('is_active method', function () {
        it('returns true when subscription is active and not expired', function () {
            $subscription = Subscription::create([
                'user_id' => $this->user->id,
                'plan_id' => $this->plan->id,
                'status' => Subscription::STATUS_ACTIVE,
                'expires_at' => now()->addDays(30),
            ]);

            expect($subscription->isActive())->toBeTrue();
        });

        it('returns false when status is not active', function () {
            $subscription = Subscription::create([
                'user_id' => $this->user->id,
                'plan_id' => $this->plan->id,
                'status' => Subscription::STATUS_PENDING,
                'expires_at' => now()->addDays(30),
            ]);

            expect($subscription->isActive())->toBeFalse();
        });

        it('returns false when subscription is expired', function () {
            $subscription = Subscription::create([
                'user_id' => $this->user->id,
                'plan_id' => $this->plan->id,
                'status' => Subscription::STATUS_ACTIVE,
                'expires_at' => now()->subDay(),
            ]);

            expect($subscription->isActive())->toBeFalse();
        });
    });

    describe('is_expired method', function () {
        it('returns true when expired', function () {
            $subscription = Subscription::create([
                'user_id' => $this->user->id,
                'plan_id' => $this->plan->id,
                'expires_at' => now()->subDay(),
            ]);

            expect($subscription->isExpired())->toBeTrue();
        });

        it('returns false when not expired', function () {
            $subscription = Subscription::create([
                'user_id' => $this->user->id,
                'plan_id' => $this->plan->id,
                'expires_at' => now()->addDays(30),
            ]);

            expect($subscription->isExpired())->toBeFalse();
        });
    });

    describe('is_in_grace_period method', function () {
        it('returns true when status is past_due and within 3 days', function () {
            $subscription = Subscription::create([
                'user_id' => $this->user->id,
                'plan_id' => $this->plan->id,
                'status' => Subscription::STATUS_PAST_DUE,
                'expires_at' => now()->subDays(2), // 2 days ago (within 3 day grace period)
            ]);

            expect($subscription->isInGracePeriod())->toBeTrue();
        });

        it('returns false when status is not past_due', function () {
            $subscription = Subscription::create([
                'user_id' => $this->user->id,
                'plan_id' => $this->plan->id,
                'status' => Subscription::STATUS_ACTIVE,
                'expires_at' => now()->subDays(2),
            ]);

            expect($subscription->isInGracePeriod())->toBeFalse();
        });

        it('returns false when past 3 days', function () {
            $subscription = Subscription::create([
                'user_id' => $this->user->id,
                'plan_id' => $this->plan->id,
                'status' => Subscription::STATUS_PAST_DUE,
                'expires_at' => now()->subDays(4), // 4 days ago (past grace period)
            ]);

            expect($subscription->isInGracePeriod())->toBeFalse();
        });
    });

    describe('should_be_released method', function () {
        it('returns true on 4th day after failed payment', function () {
            $subscription = Subscription::create([
                'user_id' => $this->user->id,
                'plan_id' => $this->plan->id,
                'status' => Subscription::STATUS_PAST_DUE,
                'expires_at' => now()->subDays(4),
            ]);

            expect($subscription->shouldBeReleased())->toBeTrue();
        });

        it('returns false before 4th day', function () {
            $subscription = Subscription::create([
                'user_id' => $this->user->id,
                'plan_id' => $this->plan->id,
                'status' => Subscription::STATUS_PAST_DUE,
                'expires_at' => now()->subDays(3),
            ]);

            expect($subscription->shouldBeReleased())->toBeFalse();
        });

        it('returns false when subscription is active', function () {
            $subscription = Subscription::create([
                'user_id' => $this->user->id,
                'plan_id' => $this->plan->id,
                'status' => Subscription::STATUS_ACTIVE,
                'expires_at' => now()->subDays(4),
            ]);

            expect($subscription->shouldBeReleased())->toBeFalse();
        });
    });
});
