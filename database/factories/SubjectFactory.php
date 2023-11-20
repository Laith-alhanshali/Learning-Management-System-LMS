<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subject>
 */
class SubjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $subjectCode = 'IP-' . $this->faker->randomNumber(3) . $this->faker->randomLetter . $this->faker->randomLetter . $this->faker->randomLetter;

        return [
            'name' => $this->faker->lastName,
            'description' => $this->faker->optional()->sentence,
            'subject_code' => $subjectCode,
            'credit_value' => $this->faker->numberBetween(1, 5),
            'image_url' => $this->faker->optional()->imageUrl,
        ];
    }
}
