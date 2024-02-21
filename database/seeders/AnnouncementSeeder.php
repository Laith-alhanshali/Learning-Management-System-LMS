<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Subject;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Subject::all()->each(function ($subject) {
            Announcement::factory(10)->create(['subject_id' => $subject->id]);
        });
    }
}
