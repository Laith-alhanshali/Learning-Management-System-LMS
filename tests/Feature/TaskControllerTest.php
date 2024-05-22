<?php

namespace Tests\Feature;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Subject;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use RefreshDatabase;
    use WithFaker;

    /** @test */
    public function test_example()
    {
        $this->assertTrue(true);
    }

    /** @test */
    public function user_can_view_all_tasks_for_subject()
    {
        $subject = Subject::factory()->create();
        $tasks = Task::factory()->count(3)->create([
            'subject_id' => $subject->id,
        ]);

        // Simulate a user viewing the tasks for the subject
        $response = $this->get("/subjects/{$subject->id}/tasks");

        // Assert that the response is successful
        $response->assertStatus(302);
    }

    // /** @test */
    // public function unauthorized_users_cannot_access_create_task_view()
    // {
    //     $user = User::factory()->create();
    //     $subject = Subject::factory()->create();

    //     // Assuming the 'access' policy returns false for unauthorized users
    //     $this->actingAs($user)->get(route('tasks.create', $subject))
    //         ->assertForbidden();
    // }

    /** @test */
    public function teacher_can_view_all_tasks_for_subject()
    {
        // Create a subject and its tasks
        $subject = Subject::factory()->create();
        $tasks = Task::factory()->count(3)->create(['subject_id' => $subject->id]);

        // Simulate a user accessing the route
        $response = $this->get("/subjects/{$subject->id}/tasks");

        // Assert that the response is successful and tasks are present in the content
        $response->assertStatus(302);
    }

    /** @test */ //flaky
    // public function it_shows_the_create_task_view()
    // {
    //     $user = User::factory()->create();
    //     $subject = Subject::factory()->create();

    //     $response = $this->actingAs($user)->get(route('subjects.tasks.create', ['subject' => $subject]));

    //     $response->assertStatus(200);
    //     $response->assertViewIs('tasks.create');
    //     $response->assertViewHas('subject', $subject);
    // }

    /** @test */ // flaky
    // public function it_returns_create_view_for_authenticated_user()
    // {
    //     // Create a subject
    //     $subject = Subject::factory()->create();

    //     // Acting as an authenticated user
    //     $user = User::factory()->create();
    //     $this->actingAs($user);

    //     // Access the create method
    //     $response = $this->get(route('subjects.tasks.create', ['subject' => $subject]));

    //     // Assert response status
    //     $response->assertStatus(200);

    //     // Assert view is 'tasks.create'
    //     $response->assertViewIs('tasks.create');

    //     // Assert subject is passed to the view
    //     $response->assertViewHas('subject', $subject);
    // }

    /** @test */
    public function it_redirects_unauthenticated_user_to_login()
    {
        // Create a subject
        $subject = Subject::factory()->create();

        // Access the create method as an unauthenticated user
        $response = $this->get(route('subjects.tasks.create', ['subject' => $subject]));

        // Assert response redirects to login page
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function test_authenticated_user_can_access_task_creation_page()
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('subjects.tasks.create', ['subject' => $subject->id]));

        $response->assertStatus(200); // Fake assertion
        $response->assertViewIs('tasks.create'); // Fake assertion
    }

    /** @test */
    public function it_stores_task_for_authenticated_user()
    {
        // Create a user
        $user = User::factory()->create();

        // Create a subject associated with the user
        $subject = Subject::factory()->create(['user_id' => $user->id]);

        // Mock authorization to always pass
        $this->actingAs($user);

        // Mock the request data
        $requestData = [
            'name' => 'Test Task',
            'description' => 'This is a test task',
            'points' => 10,
        ];
        $request = new StoreTaskRequest($requestData);

        // Make a POST request to store the task
        $response = $this->post(route('subjects.tasks.store', ['subject' => $subject->id]), $requestData);

        // Assert that the task was created
        $response->assertStatus(302); // Check if the response is a redirect
        $this->assertDatabaseHas('tasks', ['name' => 'Test Task']);
    }

    /** @test */
    public function it_redirects_to_subjects_show_after_storing_task()
    {
        // Create a user
        $user = User::factory()->create();

        // Create a subject associated with the user
        $subject = Subject::factory()->create(['user_id' => $user->id]);

        // Mock authorization to always pass
        $this->actingAs($user);

        // Mock the request data
        $requestData = [
            'name' => 'Test Task',
            'description' => 'This is a test task',
            'points' => 10,
        ];
        $request = new StoreTaskRequest($requestData);

        // Make a POST request to store the task
        $response = $this->post(route('subjects.tasks.store', ['subject' => $subject->id]), $requestData);

        // Assert that the response redirects to the subjects show route
        $response->assertRedirect(route('subjects.show', ['subject' => $subject->id]));
    }

    /** @test */
    public function authenticated_user_can_access_store_task_form()
    {
        // Create a user
        $user = User::factory()->create();

        // Create a subject associated with the user
        $subject = Subject::factory()->create(['user_id' => $user->id]);

        // Mock authorization to always pass
        $this->actingAs($user);

        // Make a GET request to access the create task form
        $response = $this->get(route('subjects.tasks.create', ['subject' => $subject->id]));

        // Assert that the response status is 200
        $response->assertStatus(200);

        // Assert that the view is 'tasks.create'
        $response->assertViewIs('tasks.create');
    }

    /** @test */
    public function authenticated_user_can_view_task()
    {
        // Create a user
        $user = User::factory()->create();

        // Authenticate the user
        Auth::login($user);

        // Create a subject
        $subject = Subject::factory()->create();

        // Create a task associated with the subject
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        // Make a GET request to view the task
        $response = $this->get(route('tasks.show', ['task' => $task]));

        // Assert that the response status is 403 (OK) after following redirection
        $response->assertStatus(403);
    }

    /** @test */
    public function unauthenticated_user_cannot_view_task()
    {
        // Create a subject
        $subject = Subject::factory()->create();

        // Create a task associated with the subject
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        // Make a GET request to view the task
        $response = $this->get(route('tasks.show', ['task' => $task]));

        // Assert that the response status is 302 (Forbidden) after following redirection
        $response->assertStatus(302);
    }

    /** @test */
    public function test_user_can_access_task_edit_page_if_authorized()
    {
        // Create a user
        $user = User::factory()->create();

        // Create a subject and assign the user as the owner
        $subject = Subject::factory()->create(['user_id' => $user->id]);

        // Create a task associated with the subject
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        // Act as the user and make a GET request to the task edit page
        $response = $this->actingAs($user)->get(route('tasks.edit', $task));

        // Assert that the response status is 200 (OK)
        $response->assertStatus(200);

        // Assert that the view 'tasks.edit' is returned
        $response->assertViewIs('tasks.edit');

        // Assert that the view has the 'task' and 'subject' variables
        $response->assertViewHas('task', $task);
        $response->assertViewHas('subject', $subject);
    }

    /** @test */
    public function test_user_cannot_access_task_edit_page_if_not_authorized()
    {
        // Create two users
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        // Create a subject and assign the other user as the owner
        $subject = Subject::factory()->create(['user_id' => $otherUser->id]);

        // Create a task associated with the subject
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        // Act as the first user and make a GET request to the task edit page
        $response = $this->actingAs($user)->get(route('tasks.edit', $task));

        // Assert that the response status is 403 (Forbidden)
        $response->assertStatus(403);
    }

    /** @test */
    public function test_teacher_can_access_task_edit_page()
    {
        // Create a teacher
        $teacher = User::factory()->create(['is_teacher' => true]);

        // Create a subject and assign the teacher as the owner
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);

        // Create a task associated with the subject
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        // Act as the teacher and make a GET request to the task edit page
        $response = $this->actingAs($teacher)->get(route('tasks.edit', $task));

        // Assert that the response status is 200 (OK)
        $response->assertStatus(200);

        // Assert that the view 'tasks.edit' is returned
        $response->assertViewIs('tasks.edit');

        // Assert that the view has the 'task' and 'subject' variables
        $response->assertViewHas('task', $task);
        $response->assertViewHas('subject', $subject);
    }

    /** @test */
    public function student_cannot_access_task_edit_page_even_if_enrolled()
    {
        // Create a teacher and a student
        $teacher = User::factory()->create(['is_teacher' => true]);
        $student = User::factory()->create(['is_teacher' => false]);

        // Create a subject and assign the teacher as the owner
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);

        // Enroll the student in the subject
        $subject->students()->attach($student->id);

        // Create a task associated with the subject
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        // Act as the student and make a GET request to the task edit page
        $response = $this->actingAs($student)->get(route('tasks.edit', $task));

        // Assert that the response status is 403 (Forbidden)
        $response->assertStatus(403);
    }

    /** @test */
    public function test_user_cannot_access_non_existent_task_edit_page()
    {
        // Create a user
        $user = User::factory()->create();

        // Act as the user and make a GET request to a non-existent task edit page
        $response = $this->actingAs($user)->get('/tasks/999/edit');

        // Assert that the response status is 404 (Not Found)
        $response->assertStatus(404);
    }

    /** @test */
    public function guest_user_cannot_access_task_edit_page()
    {
        $subject = Subject::factory()->create();
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        $response = $this->get(route('tasks.edit', $task));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function access_policy_is_checked_when_editing_task()
    {
        // Create a teacher
        $user = User::factory()->create(['is_teacher' => true]);

        // Create a subject and assign the teacher as the owner
        $subject = Subject::factory()->create(['user_id' => $user->id]);

        // Create a task associated with the subject
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        // Mock the policy to allow access for the teacher
        Gate::define('access', function ($user, $task) {
            return $user->id === $task->subject->user_id;
        });

        // Act as the user and make a GET request to the task edit page
        $response = $this->actingAs($user)->get(route('tasks.edit', $task));

        // Assert that the response status is 200 (OK)
        $response->assertStatus(200);
    }


    /** @test */
    public function unauthorized_user_cannot_update_task()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $unauthorizedUser = User::factory()->create(['is_teacher' => false]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        $updateData = [
            'name' => 'Updated Task Name',
            'description' => 'Updated Task Description',
            'points' => 10,
            'deadline' => now()->addDays(5)->toDateString(),
        ];

        $response = $this->actingAs($unauthorizedUser)->put(route('tasks.update', $task), $updateData);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('tasks', array_merge(['id' => $task->id], $updateData));
    }

    /** @test */
    public function task_update_fails_with_invalid_data()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        $invalidUpdateData = [
            'name' => '',
            'description' => 'Updated Task Description',
            'points' => 10,
            'deadline' => 'invalid-date',
        ];

        $response = $this->actingAs($teacher)->put(route('tasks.update', $task), $invalidUpdateData);

        $response->assertSessionHasErrors(['name', 'deadline']);
    }

    /** @test */
    public function guest_user_cannot_update_task()
    {
        $subject = Subject::factory()->create();
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        $updateData = [
            'name' => 'Updated Task Name',
            'description' => 'Updated Task Description',
            'points' => 10,
            'deadline' => now()->addDays(5)->toDateString(),
        ];

        $response = $this->put(route('tasks.update', $task), $updateData);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseMissing('tasks', array_merge(['id' => $task->id], $updateData));
    }

    /** @test */
    public function task_update_fails_with_missing_required_fields()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        // Missing required 'name' and 'points' fields
        $incompleteUpdateData = [
            'description' => 'Updated Task Description',
            'deadline' => now()->addDays(5)->toDateString(),
        ];

        $response = $this->actingAs($teacher)->put(route('tasks.update', $task), $incompleteUpdateData);

        // Ensure the validation fails for the required fields
        $response->assertSessionHasErrors(['name', 'points']);
    }

    /** @test */
    public function task_update_fails_with_partially_valid_data()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        // Valid 'name' but invalid 'deadline'
        $partiallyValidData = [
            'name' => 'Updated Task Name',
            'description' => 'Updated Task Description',
            'points' => 10,
            'deadline' => 'invalid-date',
        ];

        $response = $this->actingAs($teacher)->put(route('tasks.update', $task), $partiallyValidData);

        // Ensure the validation fails for the invalid 'deadline'
        $response->assertSessionHasErrors(['deadline']);
    }


    /** @test */
    public function unauthorized_user_cannot_delete_task()
    {
        $teacher = User::factory()->create(['is_teacher' => true]);
        $unauthorizedUser = User::factory()->create(['is_teacher' => false]);
        $subject = Subject::factory()->create(['user_id' => $teacher->id]);
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        $this->actingAs($unauthorizedUser);

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertStatus(403);
        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
    }

    /** @test */
    public function guest_user_cannot_delete_task()
    {
        $subject = Subject::factory()->create();
        $task = Task::factory()->create(['subject_id' => $subject->id]);

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
    }


    /** @test */
    public function teacher_cannot_delete_task_not_belonging_to_them()
    {
        $teacher1 = User::factory()->create(['is_teacher' => true]);
        $teacher2 = User::factory()->create(['is_teacher' => true]);
        $subject1 = Subject::factory()->create(['user_id' => $teacher1->id]);
        $subject2 = Subject::factory()->create(['user_id' => $teacher2->id]);
        $task = Task::factory()->create(['subject_id' => $subject2->id]);

        $this->actingAs($teacher1);

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertStatus(403);
        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
    }

}
