<?php

namespace Database\Factories;

use App\Models\Solution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Solution>
 */
class SolutionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Solution::class;

    public function definition()
    {
        return [
            'task_id' => rand(1, 10), // Adjust the range as needed
            'description' => $this->faker->sentence,
            'submission_date' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d H:i'),
            'submitter_name' => $this->faker->name,
            'submitter_email' => $this->faker->unique()->safeEmail,
            'evaluation_points' => $this->faker->optional()->numberBetween(1, 10), // Allow null with optional()
            'evaluation_time' => $this->faker->dateTimeBetween('+1 month', '+2 month')->format('Y-m-d H:i'),
            'file_path' => null,
        ];
    }

    // Add a method to set the file path
    public function withFilePath(string $filePath)
    {
        return $this->state([
            'file_path' => $filePath,
        ]);
    }
}
