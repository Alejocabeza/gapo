<?php

use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('releases reserved pain points after 3 days grace period', function () {
    // 1. Setup User and Plan
    $user = User::factory()->create(['is_subscribed' => true]);
    $plan = Plan::factory()->create();

    // 2. Create a subscription that expired 4 days ago and is in 'past_due' status
    $subscription = Subscription::create([
        'user_id' => $user->id,
        'plan_id' => $plan->id,
        'status' => Subscription::STATUS_PAST_DUE,
        'expires_at' => now()->subDays(4),
    ]);

    // 3. Create a reserved pain point for this user
    $painPoint = PainPoint::create([
        'content_hash' => 'hash123',
        'raw_text' => 'My reserved pain point',
        'source' => 'reddit',
        'is_reserved' => true,
        'user_id' => $user->id,
    ]);

    // 4. Create an MVP plan for this pain point
    $mvpPlan = MvpPlan::create([
        'pain_point_id' => $painPoint->id,
        'user_id' => $user->id,
        'plan_content' => ['vision' => ['overview' => 'Test']],
        'status' => MvpPlan::STATUS_COMPLETED,
    ]);

    // 5. Run the command
    $this->artisan('app:release-expired-reservations')
        ->expectsOutput('Iniciando proceso de liberación automática...')
        ->expectsOutput('Procesando 1 suscripciones vencidas.')
        ->expectsOutput('Proceso de liberación completado con éxito.')
        ->assertExitCode(0);

    // 6. Verify the results
    $painPoint->refresh();
    expect($painPoint->is_reserved)->toBeFalse();
    expect($painPoint->user_id)->toBeNull();

    // Check that it's now visible in the public feed (Global Scope)
    expect(PainPoint::where('id', $painPoint->id)->count())->toBe(1);

    // Check that MVP plan was soft-deleted
    expect(MvpPlan::find($mvpPlan->id))->toBeNull();
    $this->assertSoftDeleted('mvp_plans', ['id' => $mvpPlan->id]);

    // Check subscription status changed
    $subscription->refresh();
    expect($subscription->status)->toBe(Subscription::STATUS_CANCELLED);
});

it('does not release pain points within the 3 days grace period', function () {
    $user = User::factory()->create();
    $plan = Plan::factory()->create();

    // Subscription expired only 2 days ago
    $subscription = Subscription::create([
        'user_id' => $user->id,
        'plan_id' => $plan->id,
        'status' => Subscription::STATUS_PAST_DUE,
        'expires_at' => now()->subDays(2),
    ]);

    $painPoint = PainPoint::create([
        'raw_text' => 'Still reserved',
        'source' => 'twitter',
        'is_reserved' => true,
        'user_id' => $user->id,
    ]);

    $this->artisan('app:release-expired-reservations')
        ->expectsOutput('No hay suscripciones vencidas que procesar.')
        ->assertExitCode(0);

    $painPoint->refresh();
    expect($painPoint->is_reserved)->toBeTrue();
    expect($painPoint->user_id)->toBe($user->id);
});
