<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;

class PlanFactory extends Factory
{
    protected $model = Plan::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Free', 'Pro', 'Business']),
            'stripe_id' => 'price_'.$this->faker->uuid(),
            'paypal_id' => null,
            'credit_limit' => $this->faker->randomElement([0, 5, 20]),
            'reservation_limit' => $this->faker->randomElement([0, 3, 10]),
            'price' => $this->faker->randomElement([0, 19.99, 49.99]),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function free(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Free',
            'credit_limit' => 0,
            'reservation_limit' => 0,
            'price' => 0,
        ]);
    }

    public function pro(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Pro',
            'credit_limit' => 5,
            'reservation_limit' => 3,
            'price' => 19.99,
        ]);
    }

    public function business(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Business',
            'credit_limit' => 20,
            'reservation_limit' => 10,
            'price' => 49.99,
        ]);
    }
}
