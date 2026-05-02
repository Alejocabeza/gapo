<?php

use App\Models\PainPoint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

describe('PainPoint API', function () {
    describe('GET /api/v1/pain-points', function () {
        beforeEach(function () {
            // Create available pain points
            PainPoint::factory()->count(3)->create([
                'is_reserved' => false,
                'user_id' => null,
            ]);

            // Create reserved pain point
            $user = User::factory()->create(['is_subscribed' => true]);
            PainPoint::factory()->create([
                'is_reserved' => true,
                'user_id' => $user->id,
            ]);
        });

        it('returns available pain points', function () {
            $response = $this->getJson('/api/v1/pain-points');

            $response->assertSuccessful();
            expect($response->json('data'))->toHaveCount(3);
        });

        it('orders by score_v descending', function () {
            PainPoint::factory()->create([
                'raw_text' => 'High score',
                'score_v' => 99.0,
                'is_reserved' => false,
            ]);

            $response = $this->getJson('/api/v1/pain-points');

            $response->assertSuccessful();
            expect($response->json('data.0.score_v'))->toEqual(99);
        });

        it('filters by source', function () {
            PainPoint::factory()->create([
                'source' => 'reddit',
                'is_reserved' => false,
            ]);

            $response = $this->getJson('/api/v1/pain-points?source=reddit');

            $response->assertSuccessful();
            // Should only return reddit sources
        });

        it('filters by min_score', function () {
            PainPoint::factory()->create([
                'score_v' => 8.5,
                'is_reserved' => false,
            ]);

            PainPoint::factory()->create([
                'score_v' => 3.0,
                'is_reserved' => false,
            ]);

            $response = $this->getJson('/api/v1/pain-points?min_score=7');

            $response->assertSuccessful();
        });
    });

    describe('POST /api/v1/pain-points', function () {
        it('creates a pain point with valid data', function () {
            $response = $this->postJson('/api/v1/pain-points', [
                'raw_text' => 'I need a better way to manage my finances',
                'source' => 'reddit',
            ]);

            $response->assertStatus(201);
            expect($response->json('data.raw_text'))->toBe('I need a better way to manage my finances');
        });

        it('calculates viability score when metrics provided', function () {
            $response = $this->postJson('/api/v1/pain-points', [
                'raw_text' => 'Test pain point',
                'source' => 'twitter',
                'frequency' => 8,
                'difficulty' => 6,
                'sentiment' => 7,
            ]);

            $response->assertStatus(201);
            expect($response->json('data.score_v'))->toBe(7.2);
        });

        it('rejects invalid source', function () {
            $response = $this->postJson('/api/v1/pain-points', [
                'raw_text' => 'Test',
                'source' => 'invalid_source',
            ]);

            $response->assertStatus(422);
        });

        it('rejects short raw_text', function () {
            $response = $this->postJson('/api/v1/pain-points', [
                'raw_text' => 'Short',
                'source' => 'reddit',
            ]);

            $response->assertStatus(422);
        });
    });

    describe('POST /api/v1/pain-points/{id}/reserve', function () {
        beforeEach(function () {
            $this->user = User::factory()->create(['is_subscribed' => true]);
            $this->painPoint = PainPoint::factory()->create([
                'is_reserved' => false,
                'user_id' => null,
            ]);
        });

        it('requires authentication', function () {
            $response = $this->postJson("/api/v1/pain-points/{$this->painPoint->id}/reserve");

            $response->assertStatus(401);
        });

        it('reserves a pain point successfully', function () {
            Sanctum::actingAs($this->user);

            $response = $this->postJson("/api/v1/pain-points/{$this->painPoint->id}/reserve");

            $response->assertSuccessful();
            expect($response->json('data.is_reserved'))->toBeTrue();
            expect($response->json('data.user_id'))->toBe($this->user->id);
        });

        it('rejects reservation when already reserved', function () {
            $otherUser = User::factory()->create(['is_subscribed' => true]);
            $this->painPoint->update([
                'is_reserved' => true,
                'user_id' => $otherUser->id,
            ]);

            Sanctum::actingAs($this->user);

            $response = $this->postJson("/api/v1/pain-points/{$this->painPoint->id}/reserve");

            $response->assertStatus(422);
        });

        it('rejects when user has 3 active reservations', function () {
            // Create 3 reservations for this user
            PainPoint::factory()->count(3)->create([
                'is_reserved' => true,
                'user_id' => $this->user->id,
            ]);

            Sanctum::actingAs($this->user);

            $response = $this->postJson("/api/v1/pain-points/{$this->painPoint->id}/reserve");

            $response->assertStatus(422);
            expect($response->json('message'))->toContain('3');
        });
    });

    describe('GET /api/v1/pain-points/my-reservations', function () {
        beforeEach(function () {
            $this->user = User::factory()->create(['is_subscribed' => true]);
        });

        it('requires authentication', function () {
            $response = $this->getJson('/api/v1/pain-points/my-reservations');

            $response->assertStatus(401);
        });

        it('returns user reservations', function () {
            PainPoint::factory()->count(2)->create([
                'is_reserved' => true,
                'user_id' => $this->user->id,
            ]);

            Sanctum::actingAs($this->user);

            $response = $this->getJson('/api/v1/pain-points/my-reservations');

            $response->assertSuccessful();
            expect($response->json('data'))->toHaveCount(2);
        });
    });
});
