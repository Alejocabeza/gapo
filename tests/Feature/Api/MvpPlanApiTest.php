<?php

use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

describe('MvpPlan API', function () {
    describe('POST /api/v1/pain-points/{id}/generate-mvp', function () {
        beforeEach(function () {
            $this->user = User::factory()->create(['is_subscribed' => true]);
            $this->painPoint = PainPoint::factory()->create([
                'is_reserved' => true,
                'user_id' => $this->user->id,
            ]);
        });

        it('requires authentication', function () {
            $response = $this->postJson("/api/v1/pain-points/{$this->painPoint->id}/generate-mvp");

            $response->assertStatus(401);
        });

        it('generates mvp plan successfully', function () {
            Queue::fake();
            Sanctum::actingAs($this->user);

            $response = $this->postJson("/api/v1/pain-points/{$this->painPoint->id}/generate-mvp");

            $response->assertStatus(200);
            expect($response->json('data.status'))->toBe('pending');
        });

        it('rejects when pain point not reserved by user', function () {
            $otherUser = User::factory()->create(['is_subscribed' => true]);
            $otherPainPoint = PainPoint::factory()->create([
                'is_reserved' => true,
                'user_id' => $otherUser->id,
            ]);

            Sanctum::actingAs($this->user);

            $response = $this->postJson("/api/v1/pain-points/{$otherPainPoint->id}/generate-mvp");

            $response->assertStatus(404);
        });

        it('rejects when user has 5 plans this month', function () {
            // Create 5 plans this month
            MvpPlan::factory()->count(5)->create([
                'user_id' => $this->user->id,
                'created_at' => now(),
            ]);

            Sanctum::actingAs($this->user);

            $response = $this->postJson("/api/v1/pain-points/{$this->painPoint->id}/generate-mvp");

            $response->assertStatus(422);
            expect($response->json('message'))->toContain('5');
        });
    });
});
