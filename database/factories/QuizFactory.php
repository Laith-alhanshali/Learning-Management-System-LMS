<?php

namespace Database\Factories;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Quiz>
 */
class QuizFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subject_id' => Subject::factory(),
            'title' => $this->faker->sentence,
            'quiz_deadline' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d H:i:s'),
            'quiz_time' => $this->faker->numberBetween(30, 120), // Example: 30 to 120 minutes
            'type' => 'multiple_choice', // Default to 'multiple_choice'
        ];
    }
}
