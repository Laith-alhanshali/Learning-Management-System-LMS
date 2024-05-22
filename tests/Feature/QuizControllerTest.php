<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Option;
use App\Models\Question;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Subject;
use App\Models\Quiz;

class QuizControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $teacher;
    protected $student;
    protected $subject;
    protected $quiz;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a teacher
        $this->teacher = User::factory()->create(['is_teacher' => true]);

        // Create a student
        $this->student = User::factory()->create(['is_teacher' => false]);

        // Create a subject and assign it to the teacher
        $this->subject = Subject::factory()->create(['user_id' => $this->teacher->id]);

        // Enroll the student in the subject
        $this->subject->students()->attach($this->student->id);

        // Create quizzes associated with the subject
        $this->quiz = Quiz::factory()->create(['subject_id' => $this->subject->id]);
    }

    /** @test */
    public function teacher_can_access_quiz_creation_page()
    {
        $this->actingAs($this->teacher);

        $response = $this->get(route('subjects.quizzes.create', $this->subject));

        $response->assertStatus(200);
        $response->assertViewIs('quizzes.create');
        $response->assertViewHas('subject', $this->subject);
    }

    /** @test */
    public function student_cannot_access_quiz_creation_page()
    {
        $this->actingAs($this->student);

        $response = $this->get(route('subjects.quizzes.create', $this->subject));

        $response->assertStatus(403); // Forbidden
    }

    /** @test */
    public function teacher_can_view_quizzes_index()
    {
        $this->actingAs($this->teacher);

        $response = $this->get(route('subjects.quizzes.index', $this->subject));

        $response->assertStatus(200);
        $response->assertViewIs('quizzes.list');
        $response->assertViewHas('quizzes');
    }

    /** @test */
    public function student_can_view_quizzes_index()
    {
        $this->actingAs($this->student);

        $response = $this->get(route('subjects.quizzes.index', $this->subject));

        $response->assertStatus(200);
        $response->assertViewIs('quizzes.list');
        $response->assertViewHas('quizzes');
    }

    /** @test */
    public function teacher_can_store_multiple_choice_questions()
    {
        $this->actingAs($this->teacher);

        $response = $this->post(route('quizzes.storeMultipleChoice', $this->subject), [
            'quiz_id' => $this->quiz->id,
            'questions' => [
                'What is the capital of France?',
                'What is 2 + 2?',
            ],
            'options' => [
                ['Paris', 'London', 'Berlin'],
                ['3', '4', '5'],
            ],
            'correct_option' => [
                0, // Correct option index for the first question
                1, // Correct option index for the second question
            ],
            'points' => [
                10, // Points for the first question
                5, // Points for the second question
            ],
        ]);

        $response->assertRedirect(route('subjects.quizzes.index', $this->subject));

        $this->assertDatabaseHas('questions', [
            'quiz_id' => $this->quiz->id,
            'question' => 'What is the capital of France?',
        ]);

        $this->assertDatabaseHas('options', [
            'text' => 'Paris',
            'is_correct' => true,
            'points' => 10,
        ]);

        $this->assertDatabaseHas('questions', [
            'quiz_id' => $this->quiz->id,
            'question' => 'What is 2 + 2?',
        ]);

        $this->assertDatabaseHas('options', [
            'text' => '4',
            'is_correct' => true,
            'points' => 5,
        ]);
    }

    /** @test */
    public function store_multiple_choice_requires_valid_data()
    {
        $this->actingAs($this->teacher);

        $response = $this->post(route('quizzes.storeMultipleChoice', $this->subject), [
            'quiz_id' => $this->quiz->id,
            'questions' => [
                '', // Invalid question (empty)
            ],
            'options' => [
                [''], // Invalid option (empty)
            ],
            'correct_option' => [
                null, // Invalid correct option (null)
            ],
            'points' => [
                0, // Invalid points (less than 1)
            ],
        ]);

        $response->assertSessionHasErrors(['questions.0', 'options.0.0', 'correct_option.0', 'points.0']);
    }

    /** @test */
    public function student_cannot_store_multiple_choice_questions()
    {
        $this->actingAs($this->student);

        $response = $this->post(route('quizzes.storeMultipleChoice', $this->subject), [
            'quiz_id' => $this->quiz->id,
            'questions' => [
                'What is the capital of France?',
                'What is 2 + 2?',
            ],
            'options' => [
                ['Paris', 'London', 'Berlin'],
                ['3', '4', '5'],
            ],
            'correct_option' => [
                0, // Correct option index for the first question
                1, // Correct option index for the second question
            ],
            'points' => [
                10, // Points for the first question
                5, // Points for the second question
            ],
        ]);

        $response->assertStatus(403); // Forbidden
    }

    /** @test */
    public function teacher_can_store_select_correct_questions()
    {
        $this->actingAs($this->teacher);

        $response = $this->post(route('quizzes.storeSelectCorrect', $this->subject), [
            'quiz_id' => $this->quiz->id,
            'questions' => [
                'Select the correct options for France?',
                'Select the correct options for 2 + 2?',
            ],
            'options' => [
                ['Paris', 'London', 'Berlin'],
                ['3', '4', '5'],
            ],
            'correct_options' => [
                [0], // Correct option index for the first question
                [1], // Correct option index for the second question
            ],
            'points' => [
                10, // Points for the first question
                5, // Points for the second question
            ],
        ]);

        $response->assertRedirect(route('subjects.quizzes.index', $this->subject));

        $this->assertDatabaseHas('questions', [
            'quiz_id' => $this->quiz->id,
            'question' => 'Select the correct options for France?',
        ]);

        $this->assertDatabaseHas('options', [
            'text' => 'Paris',
            'is_correct' => true,
            'points' => 10,
        ]);

        $this->assertDatabaseHas('questions', [
            'quiz_id' => $this->quiz->id,
            'question' => 'Select the correct options for 2 + 2?',
        ]);

        $this->assertDatabaseHas('options', [
            'text' => '4',
            'is_correct' => true,
            'points' => 5,
        ]);
    }

    /** @test */
    public function store_select_correct_requires_valid_data()
    {
        $this->actingAs($this->teacher);

        $response = $this->post(route('quizzes.storeSelectCorrect', $this->subject), [
            'quiz_id' => $this->quiz->id,
            'questions' => [
                '', // Invalid question (empty)
            ],
            'options' => [
                [''], // Invalid option (empty)
            ],
            'correct_options' => [
                [], // Invalid correct options (empty)
            ],
            'points' => [
                0, // Invalid points (less than 1)
            ],
        ]);

        $response->assertSessionHasErrors(['questions.0', 'options.0.0', 'points.0']);
    }

    /** @test */
    public function student_cannot_store_select_correct_questions()
    {
        $this->actingAs($this->student);

        $response = $this->post(route('quizzes.storeSelectCorrect', $this->subject), [
            'quiz_id' => $this->quiz->id,
            'questions' => [
                'Select the correct options for France?',
                'Select the correct options for 2 + 2?',
            ],
            'options' => [
                ['Paris', 'London', 'Berlin'],
                ['3', '4', '5'],
            ],
            'correct_options' => [
                [0], // Correct option index for the first question
                [1], // Correct option index for the second question
            ],
            'points' => [
                10, // Points for the first question
                5, // Points for the second question
            ],
        ]);

        $response->assertStatus(403); // Forbidden
    }

    /** @test */
    public function store_requires_valid_data()
    {
        $this->actingAs($this->teacher);

        $response = $this->post(route('subjects.quizzes.store', $this->subject), [
            'questions' => [
                '', // Invalid question (empty)
            ],
            'options' => [
                [''], // Invalid option (empty)
            ],
        ]);

        $response->assertSessionHasErrors(['questions.0', 'options.0.0']);
    }

    /** @test */
    public function student_cannot_store_quiz_with_questions_and_options()
    {
        $this->actingAs($this->student);

        $response = $this->post(route('subjects.quizzes.store', $this->subject), [
            'questions' => [
                'What is the capital of France?',
                'What is 2 + 2?',
            ],
            'options' => [
                ['Paris', 'London', 'Berlin'],
                ['3', '4', '5'],
            ],
        ]);

        $response->assertStatus(403); // Forbidden
    }

    /** @test */
    public function teacher_can_view_quiz()
    {
        $this->actingAs($this->teacher);

        $response = $this->get(route('quizzes.show', ['subject' => $this->subject->id, 'quiz' => $this->quiz->id]));

        $response->assertStatus(200);
        $response->assertViewIs('quizzes.show');
        $response->assertViewHas('subject', $this->subject);
        $response->assertViewHas('quiz', $this->quiz);
        $response->assertViewHas('questions');
        $response->assertViewHas('correctOptions');

        $this->assertNotNull($this->quiz->fresh()->quiz_start_time);
    }

    protected function callProtectedMethod($quizId)
    {
        $controller = new \App\Http\Controllers\QuizController;
        $method = new \ReflectionMethod($controller, 'startQuiz');
        $method->setAccessible(true);
        $method->invoke($controller, $quizId);
    }

    /** @test */
    public function teacher_can_access_quiz_edit_page()
    {
        $this->actingAs($this->teacher);

        $response = $this->get(route('quizzes.edit', ['subject' => $this->subject->id, 'quiz' => $this->quiz->id]));

        $response->assertStatus(200);
        $response->assertViewIs('quizzes.edit');
        $response->assertViewHas('subject', $this->subject);
        $response->assertViewHas('quiz', $this->quiz);
    }

    /** @test */
    public function student_cannot_access_quiz_edit_page()
    {
        $this->actingAs($this->student);

        $response = $this->get(route('quizzes.edit', ['subject' => $this->subject->id, 'quiz' => $this->quiz->id]));

        $response->assertStatus(403);
    }

    /** @test */
    public function teacher_can_update_quiz()
    {
        $this->actingAs($this->teacher);

        $response = $this->put(route('quizzes.update', ['subject' => $this->subject->id, 'quiz' => $this->quiz->id]), [
            'quiz_title' => 'Updated Quiz Title',
            'quiz_deadline' => '2024-12-31',
            'quiz_time' => 30,
            'quiz_type' => 'multiple_choice',
        ]);

        $response->assertRedirect(route('quizzes.show', ['quiz' => $this->quiz->id]));
        $response->assertSessionHas('success', 'Quiz updated successfully.');

        $this->assertDatabaseHas('quizzes', [
            'id' => $this->quiz->id,
            'title' => 'Updated Quiz Title',
            'quiz_deadline' => '2024-12-31 00:00:00',
            'quiz_time' => 30,
            'type' => 'multiple_choice',
        ]);
    }

    /** @test */
    public function student_cannot_update_quiz()
    {
        $this->actingAs($this->student);

        $response = $this->put(route('quizzes.update', ['subject' => $this->subject->id, 'quiz' => $this->quiz->id]), [
            'quiz_title' => 'Updated Quiz Title',
            'quiz_deadline' => '2024-12-31',
            'quiz_time' => 30,
            'quiz_type' => 'multiple_choice',
        ]);

        $response->assertStatus(403);

        $this->assertDatabaseMissing('quizzes', [
            'id' => $this->quiz->id,
            'title' => 'Updated Quiz Title',
            'quiz_deadline' => '2024-12-31 00:00:00',
            'quiz_time' => 30,
            'type' => 'multiple_choice',
        ]);
    }

    // /** @test */
    // public function teacher_can_delete_quiz()
    // {
    //     $this->actingAs($this->teacher);

    //     $response = $this->delete(route('quizzes.destroy', $this->quiz->id));

    //     $response->assertRedirect(route('subjects.quizzes.index', $this->subject->id));
    //     $response->assertSessionHas('success', 'Quiz deleted successfully.');

    //     $this->assertDatabaseMissing('quizzes', ['id' => $this->quiz->id]);
    // }

    /** @test */
    public function student_cannot_delete_quiz()
    {
        $this->actingAs($this->student);

        $response = $this->delete(route('quizzes.destroy', ['subject' => $this->subject->id, 'quiz' => $this->quiz->id]));

        $response->assertStatus(403);

        $this->assertDatabaseHas('quizzes', ['id' => $this->quiz->id]);
    }

    /** @test */
    public function teacher_can_access_multiple_choice_creation_page()
    {
        $this->actingAs($this->teacher);

        $response = $this->get(route('quizzes.createMultipleChoice', $this->subject->id));

        $response->assertStatus(200);
        $response->assertViewIs('quizzes.createMultipleChoice');
        $response->assertViewHas('subject', $this->subject);
        $response->assertViewHas('quiz', $this->quiz);
    }

    /** @test */
    public function teacher_can_access_essay_creation_page()
    {
        $this->actingAs($this->teacher);

        $response = $this->get(route('quizzes.createEssay', $this->subject->id));

        $response->assertStatus(200);
        $response->assertViewIs('quizzes.createEssay');
        $response->assertViewHas('subject', $this->subject);
        $response->assertViewHas('quiz', $this->quiz);
    }

    /** @test */
    public function student_cannot_access_multiple_choice_creation_page()
    {
        $this->actingAs($this->student);

        $response = $this->get(route('quizzes.createMultipleChoice', $this->subject->id));

        $response->assertStatus(403);
    }

    /** @test */
    public function student_cannot_access_essay_creation_page()
    {
        $this->actingAs($this->student);

        $response = $this->get(route('quizzes.createEssay', $this->subject->id));

        $response->assertStatus(403);
    }

    /** @test */
    public function multiple_choice_creation_page_shows_404_if_no_quiz_exists()
    {
        // Delete the existing quiz
        $this->quiz->delete();

        $this->actingAs($this->teacher);

        $response = $this->get(route('quizzes.createMultipleChoice', $this->subject->id));

        $response->assertStatus(404);
    }

    /** @test */
    public function essay_creation_page_shows_404_if_no_quiz_exists()
    {
        // Delete the existing quiz
        $this->quiz->delete();

        $this->actingAs($this->teacher);

        $response = $this->get(route('quizzes.createEssay', $this->subject->id));

        $response->assertStatus(404);
    }

    /** @test */
    public function teacher_can_create_multiple_choice_quiz()
    {
        $this->actingAs($this->teacher);

        $response = $this->post(route('quizzes.storeMultipleChoice', $this->subject->id), [
            'questions' => ['Question 1', 'Question 2'],
            'options' => [
                ['Option 1.1', 'Option 1.2', 'Option 1.3'],
                ['Option 2.1', 'Option 2.2', 'Option 2.3']
            ],
            'correct_option' => [0, 1],
            'points' => [10, 20],
            'quiz_id' => $this->quiz->id,
        ]);

        $response->assertRedirect(route('subjects.quizzes.index', $this->subject->id));
        $this->assertDatabaseHas('questions', ['quiz_id' => $this->quiz->id, 'question' => 'Question 1']);
        $this->assertDatabaseHas('questions', ['quiz_id' => $this->quiz->id, 'question' => 'Question 2']);
        $this->assertDatabaseHas('options', ['text' => 'Option 1.1']);
        $this->assertDatabaseHas('options', ['text' => 'Option 2.1']);
    }


    /** @test */
    public function quiz_creation_fails_with_invalid_data()
    {
        $this->actingAs($this->teacher);

        $response = $this->post(route('quizzes.storeMultipleChoice', $this->subject->id), [
            'questions' => [''],
            'options' => [
                ['', '', '']
            ],
            'correct_option' => [''],
            'points' => [''],
            'quiz_id' => $this->quiz->id,
        ]);

        $response->assertSessionHasErrors(['questions.0', 'options.0.0', 'correct_option.0', 'points.0']);
    }

    /** @test */
    public function student_cannot_create_multiple_choice_quiz()
    {
        $this->actingAs($this->student);

        $response = $this->post(route('quizzes.storeMultipleChoice', $this->subject->id), [
            'questions' => ['Question 1', 'Question 2'],
            'options' => [
                ['Option 1.1', 'Option 1.2', 'Option 1.3'],
                ['Option 2.1', 'Option 2.2', 'Option 2.3']
            ],
            'correct_option' => [0, 1],
            'points' => [10, 20],
            'quiz_id' => $this->quiz->id,
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function teacher_can_create_essay_quiz()
    {
        $this->actingAs($this->teacher);

        $response = $this->post(route('quizzes.storeEssay', $this->subject->id), [
            'questions' => ['Essay Question 1'],
            'points' => [10],
            'quiz_id' => $this->quiz->id,
        ]);

        $response->assertRedirect(route('subjects.quizzes.index', $this->subject->id));
        $this->assertDatabaseHas('questions', ['quiz_id' => $this->quiz->id, 'question' => 'Essay Question 1']);
        $this->assertDatabaseHas('options', ['question_id' => Question::first()->id, 'points' => 10, 'is_correct' => true]);
    }

    /** @test */
    public function essay_quiz_creation_fails_with_invalid_data()
    {
        $this->actingAs($this->teacher);

        $response = $this->post(route('quizzes.storeEssay', $this->subject->id), [
            'questions' => [''],
            'points' => [''],
            'quiz_id' => $this->quiz->id,
        ]);

        $response->assertSessionHasErrors(['questions.0', 'points.0']);
    }

    /** @test */
    public function student_cannot_create_essay_quiz()
    {
        $this->actingAs($this->student);

        $response = $this->post(route('quizzes.storeEssay', $this->subject->id), [
            'questions' => ['Essay Question 1'],
            'points' => [10],
            'quiz_id' => $this->quiz->id,
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function teacher_can_access_create_select_correct_page()
    {
        $this->actingAs($this->teacher);

        $response = $this->get(route('quizzes.createSelectCorrect', $this->subject->id));

        $response->assertStatus(200);
        $response->assertViewIs('quizzes.createSelectCorrect');
        $response->assertViewHas('subject', $this->subject);
        $response->assertViewHas('quiz', $this->quiz);
    }

    /** @test */
    public function student_cannot_access_create_select_correct_page()
    {
        $this->actingAs($this->student);

        $response = $this->get(route('quizzes.createSelectCorrect', $this->subject->id));

        $response->assertStatus(403);
    }

    /** @test */
    // public function unauthorized_user_cannot_access_create_select_correct_page()
    // {
    //     // Ensure unauthenticated users are redirected to login
    //     $response = $this->get(route('quizzes.createSelectCorrect', $this->subject->id));

    //     $response->assertRedirect(route('login'));
    // }

    /** @test */
    public function teacher_can_view_quiz_results()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $student = User::factory()->create(['is_teacher' => false]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $subject->students()->attach($student->id);

        $quiz = Quiz::factory()->create(['subject_id' => $subject->id, 'title' => 'Sample Quiz']);
        $question = Question::factory()->create(['quiz_id' => $quiz->id]);
        $option = Option::factory()->create([
            'question_id' => $question->id,
            'text' => 'Correct Option',
            'is_correct' => true,
            'points' => 1
        ]);

        $this->actingAs($teacher);

        // Simulate the session data for answers
        $this->withSession(['quiz_answers' => [$question->id => $option->text]]);

        $response = $this->get(route('quizzes.showResults', [
            'subject' => $subject->id,
            'quiz' => $quiz->id,
            'grade' => 100
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('quizzes.results');
        $response->assertViewHas('subject', $subject);
        $response->assertViewHas('quiz', $quiz);
        $response->assertViewHas('grade', 100);
        $response->assertViewHas('questions');
        $response->assertViewHas('selectedAnswers', [$question->id => $option->text]);
    }

    /** @test */
    public function student_can_view_quiz_results()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $student = User::factory()->create(['is_teacher' => false]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $subject->students()->attach($student->id);

        $quiz = Quiz::factory()->create(['subject_id' => $subject->id, 'title' => 'Sample Quiz']);
        $question = Question::factory()->create(['quiz_id' => $quiz->id]);
        $option = Option::factory()->create([
            'question_id' => $question->id,
            'text' => 'Correct Option',
            'is_correct' => true,
            'points' => 1
        ]);

        $this->actingAs($student);

        // Simulate the session data for answers
        $this->withSession(['quiz_answers' => [$question->id => $option->text]]);

        $response = $this->get(route('quizzes.showResults', [
            'subject' => $subject->id,
            'quiz' => $quiz->id,
            'grade' => 100
        ]));

        $response->assertStatus(200);
        $response->assertViewIs('quizzes.results');
        $response->assertViewHas('subject', $subject);
        $response->assertViewHas('quiz', $quiz);
        $response->assertViewHas('grade', 100);
        $response->assertViewHas('questions');
        $response->assertViewHas('selectedAnswers', [$question->id => $option->text]);
    }

    /** @test */
    public function viewing_quiz_results_requires_quiz_answers_in_session()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $student = User::factory()->create(['is_teacher' => false]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $subject->students()->attach($student->id);

        $quiz = Quiz::factory()->create(['subject_id' => $subject->id, 'title' => 'Sample Quiz']);
        $question = Question::factory()->create(['quiz_id' => $quiz->id]);
        $option = Option::factory()->create([
            'question_id' => $question->id,
            'text' => 'Correct Option',
            'is_correct' => true,
            'points' => 1
        ]);

        $this->actingAs($student);

        // Do not set the session data for answers

        $response = $this->get(route('quizzes.showResults', [
            'subject' => $subject->id,
            'quiz' => $quiz->id,
            'grade' => 100
        ]));

        // Expect some kind of failure or redirect since session data is missing
        $response->assertStatus(302); // Redirect status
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
                    $grade += $question->options()->where('is_correct', true)->first()->points;
                }
            } elseif ($question->quiz->type === 'multiple_choice') {
                $selectedOption = Option::findOrFail($answerData);
                if ($selectedOption->is_correct) {
                    $grade += $selectedOption->points;
                }
            }
        }
        return $grade;
    }

    /** @test */
    public function calculate_grade_for_select_correct_quiz()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $student = User::factory()->create(['is_teacher' => false]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $subject->students()->attach($student->id);

        $quiz = Quiz::factory()->create(['subject_id' => $subject->id, 'title' => 'Sample Quiz', 'type' => 'select_correct']);
        $question = Question::factory()->create(['quiz_id' => $quiz->id]);
        $correctOption1 = Option::factory()->create([
            'question_id' => $question->id,
            'text' => 'Correct Option 1',
            'is_correct' => true,
            'points' => 5
        ]);
        $correctOption2 = Option::factory()->create([
            'question_id' => $question->id,
            'text' => 'Correct Option 2',
            'is_correct' => true,
            'points' => 5
        ]);
        $incorrectOption = Option::factory()->create([
            'question_id' => $question->id,
            'text' => 'Incorrect Option',
            'is_correct' => false,
            'points' => 0
        ]);

        $answers = [
            $question->id => [$correctOption1->id, $correctOption2->id]
        ];

        $grade = $this->calculateGrade($quiz, $answers);

        $this->assertEquals(5, $grade);
    }

    /** @test */
    public function calculate_grade_for_multiple_choice_quiz()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $student = User::factory()->create(['is_teacher' => false]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $subject->students()->attach($student->id);

        $quiz = Quiz::factory()->create(['subject_id' => $subject->id, 'title' => 'Sample Quiz', 'type' => 'multiple_choice']);
        $question = Question::factory()->create(['quiz_id' => $quiz->id]);
        $correctOption = Option::factory()->create([
            'question_id' => $question->id,
            'text' => 'Correct Option',
            'is_correct' => true,
            'points' => 5
        ]);
        $incorrectOption = Option::factory()->create([
            'question_id' => $question->id,
            'text' => 'Incorrect Option',
            'is_correct' => false,
            'points' => 0
        ]);

        $answers = [
            $question->id => $correctOption->id
        ];

        $grade = $this->calculateGrade($quiz, $answers);

        $this->assertEquals(5, $grade);
    }

    /** @test */
    public function calculate_grade_with_mixed_answers()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $student = User::factory()->create(['is_teacher' => false]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $subject->students()->attach($student->id);

        $quiz = Quiz::factory()->create(['subject_id' => $subject->id, 'title' => 'Sample Quiz', 'type' => 'multiple_choice']);
        $question1 = Question::factory()->create(['quiz_id' => $quiz->id]);
        $question2 = Question::factory()->create(['quiz_id' => $quiz->id]);
        $correctOption1 = Option::factory()->create([
            'question_id' => $question1->id,
            'text' => 'Correct Option',
            'is_correct' => true,
            'points' => 5
        ]);
        $incorrectOption1 = Option::factory()->create([
            'question_id' => $question1->id,
            'text' => 'Incorrect Option',
            'is_correct' => false,
            'points' => 0
        ]);

        $correctOption2 = Option::factory()->create([
            'question_id' => $question2->id,
            'text' => 'Correct Option',
            'is_correct' => true,
            'points' => 10
        ]);
        $incorrectOption2 = Option::factory()->create([
            'question_id' => $question2->id,
            'text' => 'Incorrect Option',
            'is_correct' => false,
            'points' => 0
        ]);

        $answers = [
            $question1->id => $correctOption1->id,
            $question2->id => $incorrectOption2->id
        ];

        $grade = $this->calculateGrade($quiz, $answers);

        $this->assertEquals(5, $grade);
    }

    /** @test */
    public function teacher_can_view_submissions()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $quiz = Quiz::factory()->create(['subject_id' => $subject->id]);
        $answers = Answer::factory()->count(3)->create(['quiz_id' => $quiz->id]);

        $this->actingAs($teacher);

        $response = $this->get(route('quizzes.viewSubmissions', ['subject' => $subject->id, 'quiz' => $quiz->id]));

        $response->assertStatus(200);
        $response->assertViewIs('quizzes.submissions');
        $response->assertViewHas('subject', $subject);
        $response->assertViewHas('quiz', $quiz);
        $response->assertViewHas('submissions', function ($submissions) use ($answers) {
            return $submissions->count() === $answers->count();
        });
    }

    /** @test */
    public function student_cannot_view_submissions()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $student = User::factory()->create(['is_teacher' => false]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $quiz = Quiz::factory()->create(['subject_id' => $subject->id]);
        Answer::factory()->count(3)->create(['quiz_id' => $quiz->id]);

        $this->actingAs($student);

        $response = $this->get(route('quizzes.viewSubmissions', ['subject' => $subject->id, 'quiz' => $quiz->id]));

        $response->assertStatus(403);
    }
}
