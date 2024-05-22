<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Option;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index(Subject $subject)
    {
        $this->authorize('viewAny', [Quiz::class, $subject]);
        $quizzes = $subject->quizzes()->latest()->get(); // Fetch quizzes associated with the subject
        return view('quizzes.list', compact('quizzes', 'subject'));
    }

    public function create(Subject $subject)
    {
        $this->authorize('create', [Quiz::class, $subject]);
        return view('quizzes.create', compact('subject'));
    }

    public function storeMultipleChoice(Request $request, Subject $subject)
    {
        $this->authorize('create', [Quiz::class, $subject]);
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
        $this->authorize('create', [Quiz::class, $subject]);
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
        $this->authorize('create', [Quiz::class, $subject]);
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

    protected function startQuiz($id)
    {
        $quiz = Quiz::findOrFail($id);
        if (!$quiz->quiz_start_time) {
            $quiz->quiz_start_time = now(); // or any other appropriate time
        }
        // Initialize submitted_by column as an empty array if it's null
        if (is_null($quiz->submitted_by)) {
            $quiz->submitted_by = [];
        }

        $quiz->save();

        // other logic
    }

    public function show(Subject $subject, Quiz $quiz)
    {
        $subject = $quiz->subject;

        // Retrieve all quizzes with the same name as the current quiz
        $relatedQuizzes = Quiz::where('title', $quiz->title)->get();

        // Collect all questions associated with the related quizzes
        $questions = collect();
        foreach ($relatedQuizzes as $relatedQuiz) {
            $questions = $questions->merge($relatedQuiz->questions()->with('options')->get());
        }

        // Fetch correct options for each question
        $correctOptions = [];
        foreach ($questions as $question) {
            $correctOptions[$question->id] = $question->options->where('is_correct', true)->pluck('id')->toArray();
        }

        $this->startQuiz($quiz->id);

        return view('quizzes.show', compact('subject', 'quiz', 'questions', 'correctOptions'));
    }

    public function edit(Subject $subject, Quiz $quiz)
    {
        // Check if the logged-in user is authorized to edit the quiz
        $this->authorize('edit', $quiz);
        $subject = $quiz->subject;
        // Return the view to edit the quiz
        return view('quizzes.edit', compact('subject', 'quiz'));
    }

    public function update(Request $request, Subject $subject, Quiz $quiz)
    {
        // Check if the logged-in user is authorized to update the quiz
        $this->authorize('update', $quiz);

        // Validate the request data
        $request->validate([
            'quiz_title' => 'required|string|max:255',
            'quiz_deadline' => 'required|date',
            'quiz_time' => 'required|numeric|min:1',
            'quiz_type' => 'required|string|in:multiple_choice,essay,select_correct', // Add more options if needed
        ]);

        // Update quiz details
        $quiz->update([
            'title' => $request->quiz_title,
            'quiz_deadline' => $request->quiz_deadline,
            'quiz_time' => $request->quiz_time,
            'type' => $request->quiz_type,
        ]);

        // Redirect back to the quiz page with a success message
        return redirect()->route('quizzes.show', ['subject' => $subject->id, 'quiz' => $quiz->id])->with('success', 'Quiz updated successfully.');
    }

    public function destroy(Subject $subject, Quiz $quiz)
    {
        // Check if the logged-in user is authorized to delete the quiz
        $this->authorize('edit', $quiz);

        // Delete the quiz
        $quiz->delete();

        // Redirect back to the quizzes index page with a success message
        return redirect()->route('subjects.quizzes.index', ['subject' => $subject->id])->with('success', 'Quiz deleted successfully.');
    }


    // Additional methods for creating specific types of quizzes
    public function createMultipleChoice(Subject $subject)
    {
        $this->authorize('create', [Quiz::class, $subject]);
        $quiz = $subject->quizzes()->latest()->first();
        if (!$quiz) {
            // Handle the case where the quiz doesn't exist
            abort(404, 'Quiz not found for this subject.');
        }
        return view('quizzes.createMultipleChoice', compact('subject', 'quiz'));
    }

    public function createEssay(Subject $subject)
    {
        $this->authorize('create', [Quiz::class, $subject]);
        $quiz = $subject->quizzes()->latest()->first();
        if (!$quiz) {
            // Handle the case where the quiz doesn't exist
            abort(404, 'Quiz not found for this subject.');
        }
        return view('quizzes.createEssay', compact('subject', 'quiz'));
    }

    public function storeEssay(Request $request, Subject $subject)
    {
        $this->authorize('create', [Quiz::class, $subject]);
        // Validate the request data
        $request->validate([
            'questions.*' => 'required|string|max:255',
            'points.*' => 'required|integer|min:1', // Adjusted validation rule for points
            'quiz_id' => 'required|exists:quizzes,id',
        ]);

        // Retrieve the quiz ID from the request
        $quizId = $request->input('quiz_id');

        // Find the quiz by ID
        $quiz = Quiz::findOrFail($quizId);

        // Loop through each question and its points
        foreach ($request->questions as $questionIndex => $question) {
            $newQuestion = new Question();
            $newQuestion->quiz_id = $quiz->id; // Associate the question with the quiz
            $newQuestion->question = $question;
            $newQuestion->save();

            // Create an option for the question to store the points
            $option = new Option();
            $option->text = ''; // Empty text for the hidden option
            $option->question_id = $newQuestion->id; // Associate the option with the question
            $option->points = $request->input('points.' . $questionIndex); // Set points for the option
            $option->is_correct = true; // This is just for database consistency, as it's not used for essay questions
            $option->save();
        }

        // Redirect to the quizzes index page or any other appropriate page
        return redirect()->route('subjects.quizzes.index', ['subject' => $subject]);
    }

    public function createSelectCorrect(Subject $subject)
    {
        $this->authorize('create', [Quiz::class, $subject]);
        // $this->authorize('edit', $quiz);
        $quiz = $subject->quizzes()->latest()->first();
        if (!$quiz) {
            // Handle the case where the quiz doesn't exist
            abort(404, 'Quiz not found for this subject.');
        }
        return view('quizzes.createSelectCorrect', compact('subject', 'quiz'));
    }

    public function processTypeSelection(Request $request, Subject $subject)
    {
        $this->authorize('create', [Quiz::class, $subject]);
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
        $quiz->subject_id = $subject->id;
        $quiz->type = $quizType; // Save the quiz type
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

    public function submit(Request $request, Subject $subject, Quiz $quiz)
    {
        $user = Auth::user();
        // Get the current user's ID
        $userId = Auth::id();
        // Add the current user's ID to the submitted IDs array if it's not already present
        $submittedBy = $quiz->submitted_by ?? [];
        if (!is_array($submittedBy)) {
            $submittedBy = json_decode($submittedBy, true) ?? [];
        }

        // Check if the user ID is already in the submittedBy array
        if (!in_array($userId, $submittedBy)) {
            // If not, add the user ID
            $submittedBy[] = $userId;
            $quiz->submitted_by = $submittedBy;
            $quiz->save();
        }

        // Validate the form data
        $validatedData = $request->validate([
            'answers.*' => 'required', // Assuming each answer is required
        ]);

        $answers = $validatedData['answers'] ?? []; // Check if answers array is set, otherwise use an empty array

        // Save the answers to the students_answers attribute
        $studentsAnswers = [];
        foreach ($answers as $questionId => $answer) {
            $studentsAnswers[$questionId] = $answer;
        }

        // Calculate the grade
        if (!empty($answers)) {
            $grade = $this->calculateGrade($quiz, $answers);
        } else {
            $grade = 0;
        }

        // Save the answers and grade in the database
        $answer = new Answer();
        $answer->quiz_id = $quiz->id;
        $answer->user_id = $user->id;
        $answer->submitter_name = $user->name;
        $answer->submission_date = now()->format('Y-m-d H:i');
        $answer->grade = $grade;
        $answer->students_answers = json_encode($studentsAnswers); // Save the answers to students_answers attribute
        $answer->quiz_name = $quiz->title; // Set the quiz name
        $answer->save();
        // Redirect to the quiz results page
        return redirect()->route('quizzes.showResults', [
            'subject' => $subject,
            'quiz' => $quiz,
            'grade' => $grade
        ]);
    }

    public function showResults(Subject $subject, Quiz $quiz, $grade)
    {
        // Retrieve questions and options for the quiz
        $questions = Question::whereHas('quiz', function ($query) use ($quiz) {
            $query->where('title', $quiz->title);
        })->with('options')->get();

        // Check if the quiz answers are present in the session
        // if (!session()->has('quiz_answers')) {
        //     return redirect()->route('subjects.quizzes.index', $subject)->with('error', 'Quiz answers not found in session.');
        // }

        // Convert the JSON string of answers into an array
        $selectedAnswers = session('quiz_answers');

        // Return the view to display quiz results
        return view('quizzes.results', compact('subject', 'quiz', 'grade', 'questions', 'selectedAnswers'));
    }

    protected function calculateGrade($quiz, $answers)
    {
        $grade = 0;
        foreach ($answers as $questionId => $answerData) {
            $question = Question::findOrFail($questionId);
            if ($question->quiz->type === 'select_correct') {
                $correctOptions = $question->options()->where('is_correct', true)->pluck('id')->toArray();
                sort($correctOptions);

                // Ensure $answerData is always treated as an array
                if (!is_array($answerData)) {
                    $answerData = [$answerData];
                }
                $answerData = array_map('intval', $answerData);
                sort($answerData);
                if ($correctOptions === $answerData) {
                    // dd($correctOptions, $answerData, $grade);
                    $grade += $question->options()->where('is_correct', true)->first()->points;
                }
            } elseif ($question->quiz->type === 'multiple_choice') {
                $selectedOption = Option::findOrFail($answerData);
                if ($selectedOption->is_correct) {
                    $grade += $selectedOption->points;
                    // dd($grade);
                }
            }
        }
        // dd("this is the grade", $grade);
        return $grade;
    }

    public function viewSubmissions(Subject $subject, Quiz $quiz)
    {
        // Check if the logged-in user is authorized to view submissions
        $this->authorize('create', [Quiz::class, $subject]);

        // Retrieve submissions for the quiz
        $submissions = $quiz->answers()->with('user')->get();

        // Return the view to display submissions
        return view('quizzes.submissions', compact('subject', 'quiz', 'submissions'));
    }

    public function viewSubmissionDetails(Subject $subject, Quiz $quiz, $userId)
    {
        // Check if the logged-in user is authorized to view submission details
        if (!Auth::user()->is_teacher || Auth::user()->id !== $subject->teacher->id) {
            abort(403, 'Unauthorized action.');
        }

        // Retrieve quizzes with the same name as the current quiz
        $quizzes = Quiz::where('title', $quiz->title)->pluck('id');

        // Retrieve submissions by user id for all quizzes with the same name
        $submissions = Answer::whereIn('quiz_id', $quizzes)
            ->where('user_id', $userId)
            ->with('user')
            ->get();

        $submission = Answer::where('quiz_id', $quiz->id)->where('user_id', $userId)->firstOrFail();

        // Retrieve questions for all quizzes with the same name
        $questions = Question::whereIn('quiz_id', $quizzes)->with('options')->get();
        // Return the view to display submission details
        return view('quizzes.submission-details', compact('subject', 'quiz', 'submission', 'submissions', 'questions'));
    }

    public function updateGrade(Request $request, Subject $subject, Quiz $quiz, $userId)
    {
        // Retrieve the submission by user id
        $submission = Answer::where('quiz_id', $quiz->id)->where('user_id', $userId)->firstOrFail();

        // Update the grade
        $submission->grade = $request->grade;
        $submission->save();

        return response()->json(['message' => 'Grade updated successfully']);
    }
}
