<?php

namespace Database\Factories;

use App\Models\AiUsageLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AiUsageLogFactory extends Factory
{
    protected $model = AiUsageLog::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'action_type' => $this->faker->randomElement([
                AiUsageLog::ACTION_MVP_GENERATION,
                AiUsageLog::ACTION_VIABILITY_SCORING,
                AiUsageLog::ACTION_TEXT_NORMALIZATION,
            ]),
            'credits_consumed' => $this->faker->numberBetween(1, 10),
            'model_used' => 'deepseek-chat',
        ];
    }

    public function mvpGeneration(): static
    {
        return $this->state(fn (array $attributes) => [
            'action_type' => AiUsageLog::ACTION_MVP_GENERATION,
            'credits_consumed' => 1,
        ]);
    }

    public function viabilityScoring(): static
    {
        return $this->state(fn (array $attributes) => [
            'action_type' => AiUsageLog::ACTION_VIABILITY_SCORING,
            'credits_consumed' => 1,
        ]);
    }
}
