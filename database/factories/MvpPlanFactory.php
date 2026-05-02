<?php

namespace Database\Factories;

use App\Models\MvpPlan;
use App\Models\PainPoint;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MvpPlanFactory extends Factory
{
    protected $model = MvpPlan::class;

    public function definition(): array
    {
        return [
            'pain_point_id' => PainPoint::factory(),
            'user_id' => User::factory(),
            'plan_content' => [
                'vision' => [
                    'overview' => 'Test vision',
                    'differential_value' => 'Test differential',
                ],
                'functionalities' => [
                    ['name' => 'Feature 1', 'description' => 'Description 1', 'priority' => 'high'],
                ],
                'flows' => [
                    'user_journey' => 'Test journey',
                    'key_screens' => ['Screen1', 'Screen2'],
                ],
                'architecture' => [
                    'recommended_stack' => [
                        'frontend' => 'React',
                        'backend' => 'Laravel',
                        'database' => 'PostgreSQL',
                    ],
                    'folder_structure' => 'src/\n  app/\n  resources/',
                    'mermaid_diagram' => 'graph TD; A-->B;',
                ],
            ],
            'status' => MvpPlan::STATUS_PENDING,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MvpPlan::STATUS_COMPLETED,
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MvpPlan::STATUS_FAILED,
        ]);
    }

    public function generating(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MvpPlan::STATUS_GENERATING,
        ]);
    }
}
