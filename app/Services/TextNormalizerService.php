<?php

namespace App\Services;

class TextNormalizerService
{
    /**
     * Normalize text by removing emojis, extra spaces, and converting to lowercase.
     */
    public function normalize(string $text): string
    {
        // Remove emojis using regex pattern
        $text = $this->removeEmojis($text);

        // Remove extra spaces
        $text = $this->removeExtraSpaces($text);

        // Convert to lowercase
        $text = strtolower($text);

        // Trim whitespace
        return trim($text);
    }

    /**
     * Remove emojis from text.
     */
    public function removeEmojis(string $text): string
    {
        // Match emojis and symbols
        $pattern = '/[\x{1F600}-\x{1F64F}]/u';
        $text = preg_replace($pattern, '', $text);

        $pattern = '/[\x{1F300}-\x{1F5FF}]/u';
        $text = preg_replace($pattern, '', $text);

        $pattern = '/[\x{1F680}-\x{1F6FF}]/u';
        $text = preg_replace($pattern, '', $text);

        $pattern = '/[\x{2600}-\x{26FF}]/u';
        $text = preg_replace($pattern, '', $text);

        $pattern = '/[\x{2700}-\x{27BF}]/u';
        $text = preg_replace($pattern, '', $text);

        // Remove other unicode symbols
        $text = preg_replace('/[\x{1F1E0}-\x{1F1FF}]/u', '', $text); // Flags

        return $text;
    }

    /**
     * Remove extra spaces from text.
     */
    public function removeExtraSpaces(string $text): string
    {
        // Replace multiple spaces with single space
        return preg_replace('/\s+/', ' ', $text);
    }

    /**
     * Generate SHA-256 hash for text deduplication.
     */
    public function generateHash(string $text): string
    {
        return hash('sha256', $this->normalize($text));
    }

    /**
     * Calculate viability score based on frequency, difficulty, and sentiment.
     * V = (F * 0.5) + (D * 0.3) + (S * 0.2)
     */
    public function calculateViabilityScore(int $frequency, int $difficulty, int $sentiment): float
    {
        $score = ($frequency * 0.5) + ($difficulty * 0.3) + ($sentiment * 0.2);

        return round($score, 2);
    }
}
