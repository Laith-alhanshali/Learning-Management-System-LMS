<?php

namespace Database\Seeders;

use App\Models\Solution;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class SolutionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('solutions')->truncate();
        $faker = Faker::create();
        $tasks = Task::all();
        $users = User::all();

        foreach ($tasks as $task) {
            foreach ($users as $user) {
                $solution = Solution::factory()->create([
                    'task_id' => $task->id,
                    'description' => $faker->sentence,
                    'submission_date' => $faker->dateTimeBetween('now', '+1 month')->format('Y-m-d H:i'),
                    'submitter_name' => $user->name,
                    'submitter_email' => $user->email,
                    'evaluation_points' => $faker->optional(0.3, null)->numberBetween(1, 10),
                    'evaluation_time' => $faker->dateTimeBetween('now', '+1 month')->format('Y-m-d H:i'),
                ]);
            }
        }

    }
}
