<?php

// database/factories/AnswerFactory.php

namespace Database\Factories;

use App\Models\Answer;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnswerFactory extends Factory
{
    protected $model = Answer::class;

    public function definition()
    {
        return [
            'quiz_id' => Quiz::factory(),
            'user_id' => User::factory(),
            'submitter_name' => $this->faker->name,
            'submission_date' => $this->faker->dateTime,
            'grade' => $this->faker->numberBetween(0, 100),
            'students_answers' => json_encode([$this->faker->sentence]),
            'quiz_name' => $this->faker->sentence,
        ];
    }
}
