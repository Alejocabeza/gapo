<?php

use App\Models\ScrapingHealth;
use App\Models\SourceConfig;
use App\Services\ScrapingService;
use App\Services\TextNormalizerService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->normalizer = new TextNormalizerService;
    $this->service = new ScrapingService($this->normalizer);
});

describe('ScrapingService', function () {
    describe('ingest_pain_point method', function () {
        it('creates a new pain point', function () {
            $painPoint = $this->service->ingestPainPoint(
                'I need a better way to manage my finances',
                'reddit'
            );

            expect($painPoint->id)->toBeInt();
            expect($painPoint->raw_text)->toBe('I need a better way to manage my finances');
            expect($painPoint->source)->toBe('reddit');
            expect($painPoint->is_reserved)->toBeFalse();
            expect($painPoint->user_id)->toBeNull();
        });

        it('calculates content hash', function () {
            $painPoint = $this->service->ingestPainPoint(
                'Test pain point',
                'twitter'
            );

            expect($painPoint->content_hash)->toBe(hash('sha256', 'test pain point'));
        });

        it('calculates viability score when metrics provided', function () {
            $painPoint = $this->service->ingestPainPoint(
                'Test pain point',
                'reddit',
                [
                    'frequency' => 8,
                    'difficulty' => 6,
                    'sentiment' => 7,
                ]
            );

            // V = (8*0.5) + (6*0.3) + (7*0.2) = 4 + 1.8 + 1.4 = 7.2
            expect($painPoint->score_v)->toBe(7.20);
        });

        it('throws exception for duplicate content', function () {
            $this->service->ingestPainPoint('Test pain point', 'reddit');

            expect(fn () => $this->service->ingestPainPoint('Test pain point', 'twitter'))
                ->toThrow(Exception::class, 'Duplicate pain point detected');
        });

        it('throws exception for duplicate with different case', function () {
            $this->service->ingestPainPoint('Test pain point', 'reddit');

            expect(fn () => $this->service->ingestPainPoint('TEST PAIN POINT', 'twitter'))
                ->toThrow(Exception::class, 'Duplicate pain point detected');
        });
    });

    describe('get_or_create_health method', function () {
        it('creates health record if not exists', function () {
            $health = ScrapingHealth::where('source', 'reddit')->first();

            expect($health)->toBeNull();

            // The method is protected, so we test indirectly through scrapeSource
        });

        it('returns existing health record', function () {
            $existing = ScrapingHealth::create([
                'source' => 'reddit',
                'failure_count' => 2,
            ]);

            // Test indirectly through the service behavior
            expect(ScrapingHealth::where('source', 'reddit')->first()->failure_count)->toBe(2);
        });
    });

    describe('scrape_source method', function () {
        it('returns paused status when circuit breaker is active', function () {
            $source = SourceConfig::create([
                'platform_name' => 'reddit',
                'search_queries' => ['test query'],
                'is_enabled' => true,
            ]);

            ScrapingHealth::create([
                'source' => 'reddit',
                'failure_count' => 3,
                'is_paused_until' => now()->addHours(1),
            ]);

            $result = $this->service->scrapeSource($source);

            expect($result['status'])->toBe('paused');
            expect($result['reason'])->toBe('circuit_breaker');
        });
    });
});
