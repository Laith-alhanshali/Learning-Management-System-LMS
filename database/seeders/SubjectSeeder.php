<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // public function run(): void
    // {
    //     DB::table('subjects')->truncate();
    //     Subject::factory()
    //         ->hasTasks(5)
    //         ->count(10)
    //         ->create();
    // }

    public function run(): void
    {
        // Truncate the existing records to start fresh
        DB::table('subjects')->truncate();
        DB::table('tasks')->truncate();

        // Create subjects and associated tasks
        $users = User::all();
        Subject::factory()
            ->for($users->random())
            ->has(Task::factory()->count(5), 'tasks')
            ->count(10)
            ->create();
    }


}
