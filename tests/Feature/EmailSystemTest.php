<?php

use App\Mail\WelcomeSubscriber;
use App\Mail\WeeklyTopPainPoints;
use App\Models\PainPoint;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

it('sends a welcome email when a subscription is activated', function () {
    Mail::fake();

    $user = User::factory()->create();
    $plan = Plan::factory()->create();
    
    $subscription = Subscription::create([
        'user_id' => $user->id,
        'plan_id' => $plan->id,
        'status' => 'pending',
    ]);

    $subscription->update(['status' => Subscription::STATUS_ACTIVE]);

    Mail::assertQueued(WelcomeSubscriber::class, function ($mail) use ($user) {
        return $mail->hasTo($user->email) && $mail->user->id === $user->id;
    });
});

it('sends weekly top pain points to subscribers', function () {
    Mail::fake();

    // Create subscribers
    $subscriber = User::factory()->create(['is_subscribed' => true]);
    $nonSubscriber = User::factory()->create(['is_subscribed' => false]);

    // Create top pain points
    PainPoint::factory()->count(5)->create([
        'score_v' => 9.0,
        'is_reserved' => false,
        'user_id' => null,
    ]);

    // Run the command
    $this->artisan('app:send-weekly-top-pain-points')
        ->expectsOutput('Encontradas 5 dolencias top.')
        ->expectsOutput('Email enviado correctamente a 1 suscriptores.')
        ->assertExitCode(0);

    Mail::assertQueued(WeeklyTopPainPoints::class, function ($mail) use ($subscriber) {
        return $mail->hasTo($subscriber->email) && $mail->painPoints->count() === 5;
    });

    Mail::assertNotQueued(WeeklyTopPainPoints::class, function ($mail) use ($nonSubscriber) {
        return $mail->hasTo($nonSubscriber->email);
    });
});
