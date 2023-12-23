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

    public function run(): void
    {
        // Truncate the existing records to start fresh
        DB::table('subjects')->truncate();
        DB::table('tasks')->truncate();

        // Create subjects and associated tasks
        $users = User::all();
        foreach ($users as $user) {
            Subject::factory()
                ->for($user)
                ->has(Task::factory()->count(2), 'tasks') // Adjust the count as needed
                ->count(5) // Adjust the count as needed
                ->create();
        }
    }


}
