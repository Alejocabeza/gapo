<?php

use App\Services\TextNormalizerService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

describe('TextNormalizerService', function () {
    beforeEach(function () {
        $this->service = new TextNormalizerService;
    });

    describe('normalize method', function () {
        it('converts text to lowercase', function () {
            $result = $this->service->normalize('HELLO WORLD');

            expect($result)->toBe('hello world');
        });

        it('removes extra spaces', function () {
            $result = $this->service->normalize('Hello    World   Test');

            expect($result)->toBe('hello world test');
        });

        it('trims whitespace', function () {
            $result = $this->service->normalize('  Hello World  ');

            expect($result)->toBe('hello world');
        });

        it('removes emojis', function () {
            $result = $this->service->normalize('Hello 👋 World 🎉');

            expect($result)->toBe('hello world');
        });

        it('handles mixed content', function () {
            $result = $this->service->normalize('  I NEED A BETTER APP! 🎯  ');

            expect($result)->toBe('i need a better app!');
        });
    });

    describe('remove_emojis method', function () {
        it('removes common emojis', function () {
            $text = 'Hello 😀 World 🌟';
            $result = $this->service->removeEmojis($text);

            expect($result)->toBe('Hello  World ');
        });

        it('removes flag emojis', function () {
            $text = 'Hello 🇺🇸 World';
            $result = $this->service->removeEmojis($text);

            expect($result)->toBe('Hello  World');
        });

        it('leaves regular text unchanged', function () {
            $text = 'Hello World';
            $result = $this->service->removeEmojis($text);

            expect($result)->toBe('Hello World');
        });
    });

    describe('remove_extra_spaces method', function () {
        it('collapses multiple spaces to single space', function () {
            $result = $this->service->removeExtraSpaces('Hello    World    Test');

            expect($result)->toBe('Hello World Test');
        });

        it('handles tabs and newlines', function () {
            $result = $this->service->removeExtraSpaces("Hello\t\nWorld");

            expect($result)->toBe('Hello World');
        });
    });

    describe('generate_hash method', function () {
        it('generates consistent SHA-256 hash', function () {
            $hash1 = $this->service->generateHash('Hello World');
            $hash2 = $this->service->generateHash('Hello World');

            expect($hash1)->toBe($hash2);
        });

        it('generates different hash for different text', function () {
            $hash1 = $this->service->generateHash('Hello World');
            $hash2 = $this->service->generateHash('Hello World!');

            expect($hash1)->not->toBe($hash2);
        });

        it('normalizes text before hashing', function () {
            $hash1 = $this->service->generateHash('  HELLO WORLD  ');
            $hash2 = $this->service->generateHash('hello world');

            expect($hash1)->toBe($hash2);
        });

        it('returns 64 character hash', function () {
            $hash = $this->service->generateHash('Test');

            expect(strlen($hash))->toBe(64);
        });
    });

    describe('calculate_viability_score method', function () {
        it('calculates score with formula V = (F * 0.5) + (D * 0.3) + (S * 0.2)', function () {
            // F=10, D=10, S=10 => (10*0.5) + (10*0.3) + (10*0.2) = 5 + 3 + 2 = 10
            $score = $this->service->calculateViabilityScore(10, 10, 10);

            expect($score)->toBe(10.0);
        });

        it('calculates with mixed values', function () {
            // F=8, D=6, S=7 => (8*0.5) + (6*0.3) + (7*0.2) = 4 + 1.8 + 1.4 = 7.2
            $score = $this->service->calculateViabilityScore(8, 6, 7);

            expect($score)->toBe(7.2);
        });

        it('calculates with zeros', function () {
            // F=0, D=0, S=0 => 0
            $score = $this->service->calculateViabilityScore(0, 0, 0);

            expect($score)->toBe(0.0);
        });

        it('rounds to 2 decimal places', function () {
            // F=5, D=5, S=5 => (5*0.5) + (5*0.3) + (5*0.2) = 2.5 + 1.5 + 1 = 5.0
            $score = $this->service->calculateViabilityScore(5, 5, 5);

            expect($score)->toBe(5.0);
        });
    });
});
