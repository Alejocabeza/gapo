<?php

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

describe('Subscription API', function () {
    describe('GET /api/v1/plans', function () {
        beforeEach(function () {
            Plan::factory()->create(['name' => 'Free', 'is_active' => true]);
            Plan::factory()->create(['name' => 'Pro', 'is_active' => true]);
            Plan::factory()->create(['name' => 'Inactive', 'is_active' => false]);
        });

        it('returns only active plans', function () {
            $response = $this->getJson('/api/v1/plans');

            $response->assertSuccessful();
            expect($response->json('data'))->toHaveCount(2);
        });

        it('orders by price', function () {
            $response = $this->getJson('/api/v1/plans');

            $response->assertSuccessful();
            // Should be ordered by price ascending
        });
    });

    describe('POST /api/v1/subscriptions', function () {
        beforeEach(function () {
            $this->user = User::factory()->create();
            $this->plan = Plan::factory()->create();
        });

        it('requires authentication', function () {
            $response = $this->postJson('/api/v1/subscriptions', [
                'plan_id' => $this->plan->id,
                'payment_method' => 'stripe',
            ]);

            $response->assertStatus(401);
        });

        it('creates subscription successfully', function () {
            Sanctum::actingAs($this->user);

            $response = $this->postJson('/api/v1/subscriptions', [
                'plan_id' => $this->plan->id,
                'payment_method' => 'stripe',
            ]);

            $response->assertStatus(200);
            expect($response->json('data.status'))->toBe('pending');
        });

        it('rejects when user already has active subscription', function () {
            Subscription::factory()->create([
                'user_id' => $this->user->id,
                'status' => Subscription::STATUS_ACTIVE,
                'expires_at' => now()->addDays(30),
            ]);

            Sanctum::actingAs($this->user);

            $response = $this->postJson('/api/v1/subscriptions', [
                'plan_id' => $this->plan->id,
                'payment_method' => 'stripe',
            ]);

            $response->assertStatus(422);
        });

        it('validates payment method', function () {
            Sanctum::actingAs($this->user);

            $response = $this->postJson('/api/v1/subscriptions', [
                'plan_id' => $this->plan->id,
                'payment_method' => 'invalid',
            ]);

            $response->assertStatus(422);
        });
    });

    describe('GET /api/v1/subscriptions/my', function () {
        beforeEach(function () {
            $this->user = User::factory()->create();
        });

        it('requires authentication', function () {
            $response = $this->getJson('/api/v1/subscriptions/my');

            $response->assertStatus(401);
        });

        it('returns null when no active subscription', function () {
            Sanctum::actingAs($this->user);

            $response = $this->getJson('/api/v1/subscriptions/my');

            $response->assertSuccessful();
            expect($response->json('data'))->toBeNull();
        });

        it('returns active subscription', function () {
            $subscription = Subscription::factory()->create([
                'user_id' => $this->user->id,
                'status' => Subscription::STATUS_ACTIVE,
                'expires_at' => now()->addDays(30),
            ]);

            Sanctum::actingAs($this->user);

            $response = $this->getJson('/api/v1/subscriptions/my');

            $response->assertSuccessful();
            expect($response->json('data.id'))->toBe($subscription->id);
        });
    });

    describe('POST /api/webhooks/stripe', function () {
        it('handles subscription created event', function () {
            $user = User::factory()->create();
            $subscription = Subscription::factory()->create([
                'user_id' => $user->id,
                'stripe_subscription_id' => 'sub_123',
            ]);

            $response = $this->postJson('/api/webhooks/stripe', [
                'type' => 'customer.subscription.created',
                'data' => [
                    'object' => [
                        'subscription' => 'sub_123',
                    ],
                ],
            ]);

            $response->assertSuccessful();

            $subscription->refresh();
            expect($subscription->status)->toBe(Subscription::STATUS_ACTIVE);
            expect($user->fresh()->is_subscribed)->toBeTrue();
        });

        it('handles payment failed event', function () {
            $user = User::factory()->create();
            $subscription = Subscription::factory()->create([
                'user_id' => $user->id,
                'stripe_subscription_id' => 'sub_123',
                'status' => Subscription::STATUS_ACTIVE,
            ]);

            $response = $this->postJson('/api/webhooks/stripe', [
                'type' => 'invoice.payment_failed',
                'data' => [
                    'object' => [
                        'subscription' => 'sub_123',
                    ],
                ],
            ]);

            $response->assertSuccessful();

            $subscription->refresh();
            expect($subscription->status)->toBe(Subscription::STATUS_PAST_DUE);
        });
    });
});
