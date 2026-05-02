<?php

use App\Models\Subscription;
use App\Models\User;
use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->plan = Plan::factory()->create(['price' => 29.99]);
    $this->subscription = Subscription::create([
        'user_id' => $this->user->id,
        'plan_id' => $this->plan->id,
        'status' => 'pending',
    ]);

    Config::set('services.cryptomus.api_key', 'test_key');
});

it('validates cryptomus signature and activates subscription', function () {
    $payload = [
        'order_id' => (string) $this->subscription->id,
        'status' => 'paid',
        'amount' => '29.99',
        'event' => 'payment',
    ];

    $jsonPayload = json_encode($payload);
    $sign = md5(base64_encode($jsonPayload) . 'test_key');

    $response = $this->postJson('/api/webhooks/cryptomus', $payload, [
        'sign' => $sign,
    ]);

    $response->assertSuccessful();

    $this->subscription->refresh();
    expect($this->subscription->status)->toBe(Subscription::STATUS_ACTIVE);
    expect($this->user->refresh()->is_subscribed)->toBeTrue();
});

it('rejects cryptomus webhook with invalid signature', function () {
    $payload = [
        'order_id' => (string) $this->subscription->id,
        'status' => 'paid',
        'event' => 'payment',
    ];

    $response = $this->postJson('/api/webhooks/cryptomus', $payload, [
        'sign' => 'invalid_signature',
    ]);

    $response->assertStatus(401);

    $this->subscription->refresh();
    expect($this->subscription->status)->toBe('pending');
});

it('handles cryptomus cancellation', function () {
    $payload = [
        'order_id' => (string) $this->subscription->id,
        'status' => 'cancel',
        'event' => 'payment',
    ];

    $jsonPayload = json_encode($payload);
    $sign = md5(base64_encode($jsonPayload) . 'test_key');

    $response = $this->postJson('/api/webhooks/cryptomus', $payload, [
        'sign' => $sign,
    ]);

    $response->assertSuccessful();

    $this->subscription->refresh();
    expect($this->subscription->status)->toBe(Subscription::STATUS_CANCELLED);
});
