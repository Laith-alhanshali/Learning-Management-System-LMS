<?php

namespace Database\Seeders;

use App\Models\Solution;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class SolutionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $faker = Faker::create(); // Initialize Faker
        $tasks = Task::all();
        $users = User::all();

        foreach ($tasks as $task) {
            foreach ($users as $user) {
                Solution::factory(1)->create([
                    'task_id' => $task->id,
                    'description' => $faker->sentence, // Add a description here
                    'submission_date' => now(),
                    'submitter_name' => $user->name,
                    'submitter_email' => $user->email,
                    'evaluation_points' => $faker->optional(0.3, null)->numberBetween(1, 10), // 30% chance of being null
                    'evaluation_time' => now(),
                ]);
            }
        }

    }
}
