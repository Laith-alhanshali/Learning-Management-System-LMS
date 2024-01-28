<?php

namespace Database\Seeders;

use App\Models\Subject;
use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Task::factory(10)->create([
            'subject_id' => Subject::inRandomOrder()->first()->id,
        ]);
    }
}
