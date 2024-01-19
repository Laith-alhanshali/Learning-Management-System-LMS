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

        $users = User::all();

        $users->each(function ($user) use ($users) {
            if ($user->is_teacher) {
                // Create subjects for the teacher
                $subjects = Subject::factory(2)
                    ->forTeacher($user)
                    ->hasTasks(3)
                    ->create();

                // Attach students to a random subset of subjects created for the teacher
                $randomSubsetSize = rand(5, 8);
                $randomSubjects = $subjects->shuffle()->take($randomSubsetSize);
                $students = $users->where('is_teacher', false)->shuffle()->take(3);
                $students->each(function ($student) use ($randomSubjects) {
                    $student->subjects()->attach($randomSubjects);
                });
            }
        });
    }
}
