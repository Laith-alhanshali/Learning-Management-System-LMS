<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use App\Models\User;
use App\Models\Subject;
use App\Models\Task;
use App\Models\Solution;
use Illuminate\Support\Facades\Storage;

class SolutionControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $teacher;
    protected $student;
    protected $subject;
    protected $task;

    protected function setUp(): void
    {
        parent::setUp();

        // Create a teacher and a student
        $this->teacher = User::factory()->create(['is_teacher' => true]);
        $this->student = User::factory()->create(['is_teacher' => false]);

        // Create a subject and assign it to the teacher
        $this->subject = Subject::factory()->create(['user_id' => $this->teacher->id]);

        // Enroll the student in the subject
        $this->subject->students()->attach($this->student->id);

        // Create a task for the subject
        $this->task = Task::factory()->create(['subject_id' => $this->subject->id]);
    }

    /** @test */
    public function authenticated_user_can_submit_solution()
    {
        Storage::fake('public');

        $this->actingAs($this->student);

        $response = $this->post(route('subjects.tasks.solutions.store', [$this->subject->id, $this->task->id]), [
            'comment' => 'This is a test comment.',
            'file' => UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf'),
        ]);

        $response->assertRedirect(route('tasks.show', ['subject' => $this->subject->id, 'task' => $this->task->id]));
        $response->assertSessionHas('success', 'Solution uploaded successfully!');

        $this->assertDatabaseHas('solutions', [
            'task_id' => $this->task->id,
            'description' => 'This is a test comment.',
            'submitter_name' => $this->student->name,
            'submitter_email' => $this->student->email,
        ]);

        Storage::disk('public')->assertExists('solution_files/document.pdf');
    }

    /** @test */
    public function unauthenticated_user_cannot_submit_solution()
    {
        Storage::fake('public');

        $response = $this->post(route('subjects.tasks.solutions.store', [$this->subject->id, $this->task->id]), [
            'comment' => 'This is a test comment.',
            'file' => UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf'),
        ]);

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function invalid_file_type_cannot_be_uploaded()
    {
        $this->actingAs($this->student);

        $response = $this->post(route('subjects.tasks.solutions.store', [$this->subject->id, $this->task->id]), [
            'comment' => 'This is a test comment.',
            'file' => UploadedFile::fake()->create('document.txt', 1000, 'text/plain'),
        ]);

        $response->assertSessionHasErrors(['file']);
    }

    /** @test */
    public function missing_required_fields_returns_validation_errors()
    {
        $this->actingAs($this->student);

        $response = $this->post(route('subjects.tasks.solutions.store', [$this->subject->id, $this->task->id]), []);

        $response->assertSessionHasErrors(['comment', 'file']);
    }

    /** @test */
    public function authenticated_user_can_view_solution()
    {
        $this->actingAs($this->student);

        // Create a solution for the task
        $solution = Solution::factory()->create([
            'task_id' => $this->task->id,
            'submitter_name' => $this->student->name,
            'submitter_email' => $this->student->email,
        ]);

        // Simulate a user viewing the solution
        $response = $this->get(route('solutions.show', $solution));

        // Assert that the response status is 200 (OK)
        $response->assertStatus(200);

        // Assert that the solution data is present in the response
        $response->assertSee($solution->description);
        $response->assertSee($solution->submitter_name);
        $response->assertSee($solution->submitter_email);
    }

    /** @test */
    public function unauthenticated_user_cannot_view_solution()
    {
        // Create a solution for the task
        $solution = Solution::factory()->create([
            'task_id' => $this->task->id,
            'submitter_name' => $this->student->name,
            'submitter_email' => $this->student->email,
        ]);

        // Simulate a guest user attempting to view the solution
        $response = $this->get(route('solutions.show', $solution));

        // Assert that the response redirects to login
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function authenticated_user_sees_solution_description()
    {
        $this->actingAs($this->student);

        // Create a solution for the task
        $solution = Solution::factory()->create([
            'task_id' => $this->task->id,
            'submitter_name' => $this->student->name,
            'submitter_email' => $this->student->email,
        ]);

        // Simulate a user viewing the solution
        $response = $this->get(route('solutions.show', $solution));

        // Assert that the description is present in the response
        $response->assertSee($solution->description);
    }

    /** @test */
    public function evaluate_page_displays_subject_information()
    {
        $this->actingAs($this->teacher);

        // Create a solution for the task
        $solution = Solution::factory()->create([
            'task_id' => $this->task->id,
            'submitter_name' => $this->student->name,
            'submitter_email' => $this->student->email,
        ]);

        // Simulate a user accessing the evaluation page
        $response = $this->get(route('solutions.evaluate', [$this->subject->id, $this->task->id, $solution->id]));

        // Assert that the subject data is present in the response
        $response->assertSee($this->subject->name);
    }

    /** @test */
    public function evaluate_page_displays_submission_date()
    {
        $this->actingAs($this->teacher);

        // Create a solution for the task
        $solution = Solution::factory()->create([
            'task_id' => $this->task->id,
            'submitter_name' => $this->student->name,
            'submitter_email' => $this->student->email,
            'submission_date' => now(), // Ensure submission_date is a Carbon instance
        ]);

        // Simulate a user accessing the evaluation page
        $response = $this->get(route('solutions.evaluate', [$this->subject->id, $this->task->id, $solution->id]));

        // Assert that the submission date is present in the response
        $response->assertSee($solution->submission_date->toDateTimeString());
    }

    /** @test */
    public function teacher_cannot_submit_solution_for_their_own_task()
    {
        Storage::fake('public');

        $this->actingAs($this->teacher);

        $response = $this->post(route('subjects.tasks.solutions.store', [$this->subject->id, $this->task->id]), [
            'comment' => 'This is a test comment.',
            'file' => UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf'),
        ]);

        // Redirect indicates failure due to middleware, checking for forbidden instead
        $response->assertStatus(403);
    }

    /** @test */
    public function user_cannot_view_another_students_solution()
    {
        // Create another student and a solution for that student
        $anotherStudent = User::factory()->create(['is_teacher' => false]);
        $this->subject->students()->attach($anotherStudent->id);

        $solution = Solution::factory()->create([
            'task_id' => $this->task->id,
            'submitter_name' => $anotherStudent->name,
            'submitter_email' => $anotherStudent->email,
        ]);

        // Simulate the student attempting to view another student's solution
        $response = $this->actingAs($this->student)->get(route('solutions.show', $solution));

        // Assert that the response status is 403 (Forbidden)
        $response->assertStatus(403);
    }

    /** @test */
    public function authenticated_user_can_view_own_solution()
    {
        $this->actingAs($this->student);

        // Create a solution for the task by the authenticated student
        $solution = Solution::factory()->create([
            'task_id' => $this->task->id,
            'submitter_name' => $this->student->name,
            'submitter_email' => $this->student->email,
        ]);

        // Simulate the student viewing their own solution
        $response = $this->get(route('solutions.show', $solution));

        // Assert that the response status is 200 (OK)
        $response->assertStatus(200);
    }

    /** @test */
    public function teacher_can_view_any_students_solution()
    {
        $this->actingAs($this->teacher);

        // Create a solution for the task by a student
        $solution = Solution::factory()->create([
            'task_id' => $this->task->id,
            'submitter_name' => $this->student->name,
            'submitter_email' => $this->student->email,
        ]);

        // Simulate the teacher viewing the student's solution
        $response = $this->get(route('solutions.show', $solution));

        // Assert that the response status is 200 (OK)
        $response->assertStatus(200);
    }

    /** @test */
    public function teacher_can_evaluate_students_solution()
    {
        $this->actingAs($this->teacher);

        // Create a solution for the task by a student
        $solution = Solution::factory()->create([
            'task_id' => $this->task->id,
            'submitter_name' => $this->student->name,
            'submitter_email' => $this->student->email,
        ]);

        // Simulate the teacher accessing the evaluation page
        $response = $this->get(route('solutions.evaluate', [$this->subject->id, $this->task->id, $solution->id]));

        // Assert that the response status is 200 (OK)
        $response->assertStatus(200);
    }

    /** @test */
    public function unauthorized_user_cannot_access_evaluation_page()
    {
        $unauthorizedUser = User::factory()->create(['is_teacher' => false]);
        $this->actingAs($unauthorizedUser);

        // Create a solution for the task by the student
        $solution = Solution::factory()->create([
            'task_id' => $this->task->id,
            'submitter_name' => $this->student->name,
            'submitter_email' => $this->student->email,
        ]);

        // Simulate the unauthorized user trying to access the evaluation page
        $response = $this->get(route('solutions.evaluate', [$this->subject->id, $this->task->id, $solution->id]));

        // Assert that the response status is 403 (Forbidden)
        $response->assertStatus(403);
    }

    /** @test */
    public function teacher_can_access_evaluation_page()
    {
        $this->actingAs($this->teacher);

        // Create a solution for the task by the student
        $solution = Solution::factory()->create([
            'task_id' => $this->task->id,
            'submitter_name' => $this->student->name,
            'submitter_email' => $this->student->email,
        ]);

        // Simulate the teacher accessing the evaluation page
        $response = $this->get(route('solutions.evaluate', [$this->subject->id, $this->task->id, $solution->id]));

        // Assert that the response status is 200 (OK)
        $response->assertStatus(200);

        // Assert that the subject data is present in the response
        $response->assertSee($this->subject->name);
    }

    /** @test */
    public function teacher_can_update_solution_evaluation_points()
    {
        $this->actingAs($this->teacher);

        // Create a solution for the task
        $solution = Solution::factory()->create(['task_id' => $this->task->id]);

        $updateData = ['evaluation_points' => 95];

        $response = $this->put(route('solutions.update', $solution->id), $updateData);

        $response->assertRedirect(route('solutions.show', $solution->id));
        $response->assertSessionHas('success', 'Grade modified successfully');

        $this->assertDatabaseHas('solutions', [
            'id' => $solution->id,
            'evaluation_points' => 95,
        ]);
    }

    /** @test */
    public function unauthorized_user_cannot_update_solution_evaluation_points()
    {
        $this->actingAs($this->student);

        // Create a solution for the task
        $solution = Solution::factory()->create(['task_id' => $this->task->id]);

        $updateData = ['evaluation_points' => 95];

        $response = $this->put(route('solutions.update', $solution->id), $updateData);

        $response->assertStatus(403);

        $this->assertDatabaseMissing('solutions', [
            'id' => $solution->id,
            'evaluation_points' => 95,
        ]);
    }

    /** @test */
    public function update_validation_fails_if_evaluation_points_is_missing()
    {
        $this->actingAs($this->teacher);

        // Create a solution for the task
        $solution = Solution::factory()->create(['task_id' => $this->task->id]);

        $response = $this->put(route('solutions.update', $solution->id), []);

        $response->assertSessionHasErrors(['evaluation_points']);
    }

    /** @test */
    public function update_validation_fails_if_evaluation_points_is_not_integer()
    {
        $this->actingAs($this->teacher);

        // Create a solution for the task
        $solution = Solution::factory()->create(['task_id' => $this->task->id]);

        $response = $this->put(route('solutions.update', $solution->id), ['evaluation_points' => 'not-integer']);

        $response->assertSessionHasErrors(['evaluation_points']);
    }

    /** @test */
    public function student_can_upload_file_to_solution()
    {
        Storage::fake('public');
        $this->actingAs($this->student);

        // Create a solution for the task
        $solution = Solution::factory()->create(['task_id' => $this->task->id]);

        $response = $this->post(route('solutions.upload', [
            'subject' => $this->subject->id,
            'task' => $this->task->id,
            'solution' => $solution->id,
        ]), [
            'file' => UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf'),
        ]);

        $response->assertRedirect(route('solutions.show', [
            'subject' => $this->subject->id,
            'task' => $this->task->id,
            'solution' => $solution->id,
        ]));
        $response->assertSessionHas('success', 'File uploaded successfully');

        Storage::disk('public')->assertExists('solution_files/document.pdf');
    }

    /** @test */
    public function teacher_cannot_upload_file_to_solution()
    {
        Storage::fake('public');
        $this->actingAs($this->teacher);

        // Create a solution for the task
        $solution = Solution::factory()->create(['task_id' => $this->task->id]);

        $response = $this->post(route('solutions.upload', [
            'subject' => $this->subject->id,
            'task' => $this->task->id,
            'solution' => $solution->id,
        ]), [
            'file' => UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf'),
        ]);

        $response->assertStatus(403);
        Storage::disk('public')->assertMissing('solution_files/document.pdf');
    }

    /** @test */
    public function upload_validation_fails_if_no_file_is_provided()
    {
        $this->actingAs($this->student);

        // Create a solution for the task
        $solution = Solution::factory()->create(['task_id' => $this->task->id]);

        $response = $this->post(route('solutions.upload', [
            'subject' => $this->subject->id,
            'task' => $this->task->id,
            'solution' => $solution->id,
        ]), []);

        $response->assertSessionHasErrors(['file']);
    }

    /** @test */
    public function upload_validation_fails_if_file_type_is_invalid()
    {
        $this->actingAs($this->student);

        // Create a solution for the task
        $solution = Solution::factory()->create(['task_id' => $this->task->id]);

        $response = $this->post(route('solutions.upload', [
            'subject' => $this->subject->id,
            'task' => $this->task->id,
            'solution' => $solution->id,
        ]), [
            'file' => UploadedFile::fake()->create('document.txt', 1000, 'text/plain'),
        ]);

        $response->assertSessionHasErrors(['file']);
    }

    /** @test */
    public function upload_validation_fails_if_file_exceeds_maximum_size()
    {
        $this->actingAs($this->student);

        // Create a solution for the task
        $solution = Solution::factory()->create(['task_id' => $this->task->id]);

        $response = $this->post(route('solutions.upload', [
            'subject' => $this->subject->id,
            'task' => $this->task->id,
            'solution' => $solution->id,
        ]), [
            'file' => UploadedFile::fake()->create('document.pdf', 20000, 'application/pdf'), // File size exceeds 10240 KB
        ]);

        $response->assertSessionHasErrors(['file']);
    }
}
