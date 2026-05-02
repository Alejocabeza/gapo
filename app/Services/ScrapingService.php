<?php

namespace App\Services;

use App\Models\PainPoint;
use App\Models\ScrapingHealth;
use App\Models\SourceConfig;
use Illuminate\Support\Facades\Log;

class ScrapingService
{
    protected TextNormalizerService $normalizer;

    public function __construct(TextNormalizerService $normalizer)
    {
        $this->normalizer = $normalizer;
    }

    /**
     * Scrape pain points from all enabled sources.
     */
    public function scrapeAllSources(): array
    {
        $sources = SourceConfig::enabled()->get();
        $results = [];

        foreach ($sources as $source) {
            $results[$source->platform_name] = $this->scrapeSource($source);
        }

        return $results;
    }

    /**
     * Scrape from a specific source.
     */
    public function scrapeSource(SourceConfig $source): array
    {
        // Check circuit breaker
        $health = $this->getOrCreateHealth($source->platform_name);

        if ($health->isPaused()) {
            Log::info("Scraping paused for {$source->platform_name}", [
                'remaining_minutes' => $health->getRemainingPauseMinutes(),
            ]);

            return ['status' => 'paused', 'reason' => 'circuit_breaker'];
        }

        try {
            $rawData = $this->fetchFromSource($source);
            $normalizedCount = $this->processRawData($rawData, $source->platform_name);

            $health->recordSuccess();

            return [
                'status' => 'success',
                'processed' => $normalizedCount,
            ];
        } catch (\Exception $e) {
            $shouldPause = $health->recordFailure();

            Log::error("Scraping failed for {$source->platform_name}", [
                'error' => $e->getMessage(),
                'failure_count' => $health->failure_count,
                'paused' => $shouldPause,
            ]);

            return [
                'status' => 'error',
                'error' => $e->getMessage(),
                'paused' => $shouldPause,
            ];
        }
    }

    /**
     * Fetch raw data from source (placeholder for actual scraping logic).
     */
    protected function fetchFromSource(SourceConfig $source): array
    {
        // Placeholder - replace with actual scraping implementation
        // This would use Browserless.io or residential proxies
        $queries = $source->search_queries;
        $platform = $source->platform_name;

        // Simulate API call based on platform
        // In production, this would call:
        // - Reddit API / PRAW
        // - Twitter API v2
        // - TikTok API
        // - Custom scrapers with Browserless.io

        return []; // Return empty for now
    }

    /**
     * Process raw data and create pain points.
     */
    protected function processRawData(array $rawData, string $source): int
    {
        $count = 0;

        foreach ($rawData as $item) {
            $rawText = $item['text'] ?? '';
            if (empty($rawText)) {
                continue;
            }

            // Normalize and generate hash
            $normalizedText = $this->normalizer->normalize($rawText);
            $contentHash = $this->normalizer->generateHash($normalizedText);

            // Check for duplicate (including reserved ones)
            if (PainPoint::withoutGlobalScope('available')->where('content_hash', $contentHash)->exists()) {
                continue;
            }

            // Calculate viability score if metrics provided
            $scoreV = null;
            if (isset($item['frequency'], $item['difficulty'], $item['sentiment'])) {
                $scoreV = $this->normalizer->calculateViabilityScore(
                    $item['frequency'],
                    $item['difficulty'],
                    $item['sentiment']
                );
            }

            // Create pain point
            PainPoint::create([
                'content_hash' => $contentHash,
                'raw_text' => $rawText,
                'source' => $source,
                'score_v' => $scoreV,
                'is_reserved' => false,
                'user_id' => null,
            ]);

            $count++;
        }

        return $count;
    }

    /**
     * Get or create health record for a source.
     */
    protected function getOrCreateHealth(string $source): ScrapingHealth
    {
        return ScrapingHealth::firstOrCreate(
            ['source' => $source],
            [
                'failure_count' => 0,
                'is_paused_until' => null,
            ]
        );
    }

    /**
     * Manually ingest a pain point (for API endpoint).
     */
    public function ingestPainPoint(string $rawText, string $source, ?array $metrics = null): PainPoint
    {
        $normalizedText = $this->normalizer->normalize($rawText);
        $contentHash = $this->normalizer->generateHash($normalizedText);

        // Check for duplicate (including reserved ones)
        $existing = PainPoint::withoutGlobalScope('available')->where('content_hash', $contentHash)->first();
        if ($existing) {
            throw new \Exception('Duplicate pain point detected');
        }

        // Calculate viability score if metrics provided
        $scoreV = null;
        if ($metrics && isset($metrics['frequency'], $metrics['difficulty'], $metrics['sentiment'])) {
            $scoreV = $this->normalizer->calculateViabilityScore(
                $metrics['frequency'],
                $metrics['difficulty'],
                $metrics['sentiment']
            );
        }

        return PainPoint::create([
            'content_hash' => $contentHash,
            'raw_text' => $rawText,
            'source' => $source,
            'score_v' => $scoreV,
            'is_reserved' => false,
            'user_id' => null,
        ]);
    }
}
