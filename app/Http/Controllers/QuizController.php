<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuizRequest;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    // app/Http/Controllers/QuizController.php
    public function create(Subject $subject)
    {
        $this->authorize('access', $subject);
        return view('quizzes.create', ['subject' => $subject]);
    }

    public function store(StoreQuizRequest $request, Subject $subject)
    {
        // Create a new quiz under the given subject
        $quiz = $subject->quizzes()->create($request->validated());

        // Redirect to the subject details page with a success message
        return redirect()->route('subjects.quizzes.create', ['subject' => $subject->id])->with('message', 'Quiz created successfully!');

    }
}
