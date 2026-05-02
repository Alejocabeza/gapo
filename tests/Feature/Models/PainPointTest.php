<?php

use App\Models\PainPoint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
});

describe('PainPoint Model', function () {
    it('can create a pain point', function () {
        $painPoint = PainPoint::create([
            'content_hash' => 'abc123',
            'raw_text' => 'I need a better way to manage my finances',
            'source' => 'reddit',
            'score_v' => 7.5,
            'is_reserved' => false,
            'user_id' => null,
        ]);

        expect($painPoint->id)->toBeInt();
        expect($painPoint->raw_text)->toBe('I need a better way to manage my finances');
        expect($painPoint->source)->toBe('reddit');
        expect($painPoint->score_v)->toBe(7.5);
    });

    it('auto-generates content hash on creation', function () {
        $painPoint = PainPoint::create([
            'raw_text' => 'Test pain point text',
            'source' => 'twitter',
        ]);

        expect($painPoint->content_hash)->toBe(hash('sha256', 'test pain point text'));
    });

    it('belongs to a user when reserved', function () {
        $painPoint = PainPoint::create([
            'content_hash' => 'hash123',
            'raw_text' => 'Test pain point',
            'source' => 'reddit',
            'is_reserved' => true,
            'user_id' => $this->user->id,
        ]);

        $found = PainPoint::withoutGlobalScope('available')->find($painPoint->id);
        expect($found->user->id)->toBe($this->user->id);
    });

    describe('scopes', function () {
        beforeEach(function () {
            // Available pain points (not reserved)
            PainPoint::create([
                'content_hash' => 'hash1',
                'raw_text' => 'Available pain point 1',
                'source' => 'reddit',
                'is_reserved' => false,
                'user_id' => null,
            ]);

            PainPoint::create([
                'content_hash' => 'hash2',
                'raw_text' => 'Available pain point 2',
                'source' => 'twitter',
                'is_reserved' => false,
                'user_id' => null,
            ]);

            // Reserved pain point
            PainPoint::create([
                'content_hash' => 'hash3',
                'raw_text' => 'Reserved pain point',
                'source' => 'reddit',
                'is_reserved' => true,
                'user_id' => $this->user->id,
            ]);
        });

        it('returns only available pain points', function () {
            $available = PainPoint::available()->get();

            expect($available->count())->toBe(2);
        });

        it('returns only reserved pain points', function () {
            $reserved = PainPoint::withoutGlobalScope('available')->reserved()->get();

            expect($reserved->count())->toBe(1);
        });

        it('filters by source', function () {
            $redditPainPoints = PainPoint::withoutGlobalScope('available')->fromSource('reddit')->get();

            expect($redditPainPoints->count())->toBe(2);
        });
    });

    describe('viability score calculation', function () {
        it('calculates viability score correctly', function () {
            $painPoint = new PainPoint;

            // V = (F * 0.5) + (D * 0.3) + (S * 0.2)
            // F=8, D=6, S=7 => (8*0.5) + (6*0.3) + (7*0.2) = 4 + 1.8 + 1.4 = 7.2
            $score = $painPoint->calculateViabilityScore(8, 6, 7);

            expect($score)->toBe(7.2);
        });

        it('rounds viability score to 2 decimal places', function () {
            $painPoint = new PainPoint;

            // F=5, D=5, S=5 => (5*0.5) + (5*0.3) + (5*0.2) = 2.5 + 1.5 + 1 = 5.0
            $score = $painPoint->calculateViabilityScore(5, 5, 5);

            expect($score)->toBe(5.0);
        });
    });

    describe('is_available method', function () {
        it('returns true when not reserved', function () {
            $painPoint = PainPoint::create([
                'content_hash' => 'hash1',
                'raw_text' => 'Test',
                'source' => 'reddit',
                'is_reserved' => false,
                'user_id' => null,
            ]);

            expect($painPoint->isAvailable())->toBeTrue();
        });

        it('returns false when reserved', function () {
            $painPoint = PainPoint::create([
                'content_hash' => 'hash2',
                'raw_text' => 'Test',
                'source' => 'reddit',
                'is_reserved' => true,
                'user_id' => $this->user->id,
            ]);

            $found = PainPoint::withoutGlobalScope('available')->find($painPoint->id);
            expect($found->isAvailable())->toBeFalse();
        });
    });
});
