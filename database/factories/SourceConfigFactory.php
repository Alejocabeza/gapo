<?php

namespace Database\Factories;

use App\Models\SourceConfig;
use Illuminate\Database\Eloquent\Factories\Factory;

class SourceConfigFactory extends Factory
{
    protected $model = SourceConfig::class;

    public function definition(): array
    {
        return [
            'platform_name' => $this->faker->unique()->randomElement(['reddit', 'twitter', 'tiktok', 'instagram', 'hackernews']),
            'search_queries' => [
                $this->faker->sentence(),
                $this->faker->sentence(),
            ],
            'is_enabled' => true,
            'priority' => $this->faker->numberBetween(1, 10),
        ];
    }

    public function disabled(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_enabled' => false,
        ]);
    }

    public function withQueries(array $queries): static
    {
        return $this->state(fn (array $attributes) => [
            'search_queries' => $queries,
        ]);
    }
}
