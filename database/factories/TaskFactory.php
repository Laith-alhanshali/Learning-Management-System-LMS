<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->lastName,
            'description' => $this->faker->sentence,
            'points' => $this->faker->numberBetween(1, 5),
            'deadline' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d H:i'),
        ];
    }
}
