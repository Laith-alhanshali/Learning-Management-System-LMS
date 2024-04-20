<?php

namespace App\Http\Controllers;

use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Subject $subject)
    {
        $quizzes = $subject->quizzes()->latest()->get(); // Fetch quizzes associated with the subject
        return view('quizzes.list', compact('quizzes', 'subject'));
    }

    public function create(Subject $subject)
    {
        return view('quizzes.create', compact('subject'));
    }

    public function storeMultipleChoice(Request $request, Subject $subject)
    {
        // Validate the request data
        $request->validate([
            'questions.*' => 'required|string|max:255',
            'options.*.*' => 'required|string|max:255',
            'correct_option.*' => 'required|integer',
            'points.*' => 'required|integer|min:1', // Adjusted validation rule for points
            'quiz_id' => 'required|exists:quizzes,id',
        ]);

        // Retrieve the quiz ID from the request
        $quizId = $request->input('quiz_id');

        // Find the quiz by ID
        $quiz = Quiz::findOrFail($quizId);

        // Loop through each question and its options
        foreach ($request->questions as $questionIndex => $question) {
            $newQuestion = new Question();
            $newQuestion->quiz_id = $quiz->id; // Associate the question with the quiz
            $newQuestion->question = $question;
            $newQuestion->save();

            // Loop through each option
            foreach ($request->options[$questionIndex] as $optionIndex => $optionData) {
                // Create a new option instance
                $newOption = new Option();
                $newOption->text = $optionData; // Fix here
                $newOption->question_id = $newQuestion->id; // Associate the option with the question

                // Set points for the option
                $newOption->points = $request->input('points.' . $questionIndex);

                // Check if this option is marked as correct
                if ($request->input("correct_option.$questionIndex") == $optionIndex) {
                    $newOption->is_correct = true;
                }

                $newOption->save();
            }
        }

        // Redirect to the quizzes index page or any other appropriate page
        return redirect()->route('subjects.quizzes.index', ['subject' => $subject]);
    }

    public function storeSelectCorrect(Request $request, Subject $subject)
    {
        // Validate the request data
        $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'questions.*' => 'required|string|max:255',
            'options.*.*' => 'required|string|max:255',
            'correct_options.*.*' => 'nullable|integer',
            'points.*' => 'required|integer|min:1', // Adjusted validation rule for points
        ]);

        // Retrieve the quiz ID from the request
        $quizId = $request->input('quiz_id');

        // Find the quiz by ID
        $quiz = Quiz::findOrFail($quizId);

        // Loop through each question and its options
        foreach ($request->questions as $questionIndex => $question) {
            $newQuestion = new Question();
            $newQuestion->quiz_id = $quiz->id; // Associate the question with the quiz
            $newQuestion->question = $question;
            $newQuestion->save();

            // Loop through each option
            foreach ($request->options[$questionIndex] as $optionIndex => $optionData) {
                // Create a new option instance
                $newOption = new Option();
                $newOption->text = $optionData; // Fix here
                $newOption->question_id = $newQuestion->id; // Associate the option with the question

                // Set points for the option
                $newOption->points = $request->input('points.' . $questionIndex);

                // Check if this option is marked as correct
                if (in_array($optionIndex, $request->correct_options[$questionIndex])) {
                    $newOption->is_correct = true;
                }

                $newOption->save();
            }
        }

        // Redirect to the quizzes index page or any other appropriate page
        return redirect()->route('subjects.quizzes.index', ['subject' => $subject]);
    }

    public function store(Request $request, Subject $subject)
    {
        // Validate the request data
        $request->validate([
            'questions.*' => 'required|string|max:255', // Assuming questions are strings
            'options.*.*' => 'required|string|max:255', // Assuming options are strings
        ]);

        // Create a new quiz instance
        $quiz = new Quiz();
        $quiz->title = "Multi Choice";
        $quiz->subject_id = $subject->id; // Assuming the quiz is associated with a subject
        $quiz->save();

        // Loop through each question and its options
        foreach ($request->questions as $questionIndex => $question) {
            $options = $request->options[$questionIndex];

            $newQuestion = new Question();
            $newQuestion->quiz_id = $quiz->id; // Associate the question with the newly created quiz
            $newQuestion->question = $question;
            // dd($newQuestion->question, "question:", $question);
            $newQuestion->save();

            // Loop through each option
            foreach ($options as $optionIndex => $option) {
                // Create a new option instance
                $newOption = new Option();
                $newOption->text = $option;
                $newOption->question_id = $newQuestion->id; // Associate the option with the newly created question
                $newOption->save();
            }
        }

        // Redirect to the quizzes index page or any other appropriate page
        return redirect()->route('subjects.quizzes.index', ['subject' => $subject]);
    }

    public function show(Quiz $quiz)
    {
        $subject = $quiz->subject;
        $questions = $quiz->questions()->with('options')->get();
        return view('quizzes.show', compact('subject', 'quiz', 'questions'));
    }

    public function edit(Subject $subject, Quiz $quiz)
    {
        return view('quizzes.edit', compact('subject', 'quiz'));
    }

    public function update(Request $request, Subject $subject, Quiz $quiz)
    {
        // Update quiz logic here
    }

    public function destroy(Subject $subject, Quiz $quiz)
    {
        // Delete quiz logic here
    }

    // Additional methods for creating specific types of quizzes
    public function createMultipleChoice(Subject $subject)
    {
        $quiz = $subject->quizzes()->latest()->first();
        if (!$quiz) {
            // Handle the case where the quiz doesn't exist
            abort(404, 'Quiz not found for this subject.');
        }
        return view('quizzes.createMultipleChoice', compact('subject', 'quiz'));
    }

    public function createEssay(Subject $subject)
    {
        // You can pass any necessary data to the view if needed
        return view('quizzes.createEssay', ['subject' => $subject]);
    }

    public function createSelectCorrect(Subject $subject)
    {
        $quiz = $subject->quizzes()->latest()->first();
        if (!$quiz) {
            // Handle the case where the quiz doesn't exist
            abort(404, 'Quiz not found for this subject.');
        }
        return view('quizzes.createSelectCorrect', compact('subject', 'quiz'));
    }

    public function processTypeSelection(Request $request, $subject)
    {
        // Validate the request data
        $request->validate([
            'quiz_type' => 'required|in:multiple_choice,essay,select_correct',
            'quiz_title' => 'required|string|max:255',
            'quiz_deadline' => 'required|date',
            'quiz_time' => 'required|integer|min:1', // Assuming time limit is in minutes
        ]);

        // Retrieve the request data
        $quizType = $request->quiz_type;
        $quizTitle = $request->quiz_title;
        $quizDeadline = $request->quiz_deadline;
        $quizTimeLimit = $request->quiz_time;

        // Create a new quiz instance
        $quiz = new Quiz();
        $quiz->title = $quizTitle;
        $quiz->quiz_deadline = $quizDeadline;
        $quiz->quiz_time = $quizTimeLimit;
        $quiz->subject_id = $subject;
        $quiz->save();
        // Redirect to the appropriate create page based on the selected quiz type
        switch ($quizType) {
            case 'multiple_choice':
                return redirect()->route('quizzes.createMultipleChoice', ['subject' => $subject, 'quiz' => $quiz]);
            case 'essay':
                return redirect()->route('quizzes.createEssay', ['subject' => $subject, 'quiz' => $quiz]);
            case 'select_correct':
                return redirect()->route('quizzes.createSelectCorrect', ['subject' => $subject, 'quiz' => $quiz]);
                // Handle other quiz types if needed
            default:
                // Handle invalid quiz type
                break;
        }
    }
}
