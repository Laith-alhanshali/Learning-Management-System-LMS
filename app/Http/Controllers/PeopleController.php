<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class PeopleController extends Controller
{
    public function index(Subject $subject)
    {
        // Assuming you have a 'students' relationship in your Subject model
        $students = $subject->students;

        // You can customize the view file and pass additional data as needed
        return view('subjects.people', compact('subject', 'students'));
    }
}
