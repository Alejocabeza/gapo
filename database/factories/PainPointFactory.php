<?php

namespace Database\Factories;

use App\Models\PainPoint;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PainPointFactory extends Factory
{
    protected $model = PainPoint::class;

    public function definition(): array
    {
        return [
            'content_hash' => $this->faker->sha256(),
            'raw_text' => $this->faker->sentence(),
            'source' => $this->faker->randomElement(['reddit', 'twitter', 'tiktok', 'instagram', 'hackernews']),
            'score_v' => $this->faker->randomFloat(2, 0, 10),
            'is_reserved' => false,
            'user_id' => null,
        ];
    }

    public function reserved(?User $user = null): static
    {
        return $this->state(fn (array $attributes) => [
            'is_reserved' => true,
            'user_id' => $user?->id ?? User::factory(),
        ]);
    }

    public function fromSource(string $source): static
    {
        return $this->state(fn (array $attributes) => [
            'source' => $source,
        ]);
    }

    public function withScore(float $score): static
    {
        return $this->state(fn (array $attributes) => [
            'score_v' => $score,
        ]);
    }
}
