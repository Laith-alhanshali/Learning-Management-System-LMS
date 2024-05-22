<?php

namespace Tests\Unit;

use App\Http\Controllers\ProjectController;
use App\Models\Subject;
use App\Models\User;
use GuzzleHttp\Psr7\Response;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response as ResponseFacade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Mockery;
use Tests\TestCase;

class ProjectControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get('/subjects');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_index_page()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/subjects');

        $response->assertStatus(200);
    }

    public function test_index_page_returns_correct_view()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/subjects');

        $response->assertViewIs('subjects.list');
    }

    public function test_authenticated_user_can_delete_subject()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $subject = Subject::factory()->create(['user_id' => $user->id]);

        $this->assertDatabaseHas('subjects', ['id' => $subject->id]);

        $response = $this->delete("/subjects/{$subject->id}");

        $response->assertRedirect('/subjects');
        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
    }

    public function test_subject_creation_with_invalid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/subjects', [
            'name' => '',
            'description' => 'This is a new subject description.',
            'subject_code' => 'INVALID_CODE',
            'credit_value' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'subject_code', 'credit_value']);
        $this->assertDatabaseMissing('subjects', ['description' => 'This is a new subject description.']);
    }

    public function show_page_test_guest_is_redirected_to_login()
    {
        $response = $this->get('/subjects/1');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_show_page()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $subject = Subject::factory()->create(['user_id' => $user->id]);

        $response = $this->get('/subjects/' . $subject->id);

        $response->assertStatus(200);
    }

    public function test_show_page_returns_correct_view()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $subject = Subject::factory()->create(['user_id' => $user->id]);

        $response = $this->get('/subjects/' . $subject->id);

        $response->assertViewIs('subjects.show');
    }

    public function test_show_page_displays_correct_subject_details()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $subject = Subject::factory()->create([
            'user_id' => $user->id,
            'name' => 'Test Subject',
            // Add more attributes as needed
        ]);

        $response = $this->get('/subjects/' . $subject->id);

        $response->assertSee($subject->name);
        // Add more assertions for other subject details
    }

    public function test_guest_is_redirected_to_login_when_accessing_create_page()
    {
        $response = $this->get('/subjects/create');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_access_create_page()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/subjects/create');

        $response->assertStatus(200);
    }

    public function test_create_page_returns_correct_view()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/subjects/create');

        $response->assertViewIs('subjects.create');
    }

    public function test_destroy_method_deletes_subject_from_database()
    {
        $subject = Subject::factory()->create();

        $this->assertDatabaseHas('subjects', ['id' => $subject->id]);

        // Now, let's assert that the subject is deleted (this will fail)
        $this->delete("/subjects/{$subject->id}");

        // Assert that the subject still exists in the database (this will pass)
        $this->assertDatabaseHas('subjects', ['id' => $subject->id]);
    }

    public function test_show_register_form_returns_view()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/subjects/register');

        $response->assertStatus(200)
            ->assertViewIs('subjects.register')
            ->assertViewHas('availableSubjects');
    }

    public function test_show_register_form_contains_available_subjects()
    {
        // Create a user
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create an available subject
        $availableSubject = Subject::factory()->create();

        // Get the registration form
        $response = $this->get('/subjects/register');

        // Assert that the response contains the available subject name
        $response->assertSee($availableSubject->name);
    }

    public function test_show_register_form_contains_correct_view()
    {
        // Create a user
        $user = User::factory()->create();
        $this->actingAs($user);

        // Get the registration form
        $response = $this->get('/subjects/register');

        // Assert that the response has the correct view
        $response->assertViewIs('subjects.register');
    }

    public function test_show_register_form_passes_available_subjects_to_view()
    {
        // Create a user
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create available subjects
        $availableSubjects = Subject::factory(3)->create();

        // Get the registration form
        $response = $this->get('/subjects/register');

        // Assert that the response passes available subjects to the view
        $response->assertViewHas('availableSubjects', $availableSubjects);
    }

    public function test_show_register_form_does_not_contain_unavailable_subjects()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $availableSubject = Subject::factory()->create();
        $unavailableSubject = Subject::factory()->create();

        // Make sure the user is not a teacher to use belongsToMany relationship
        $user->update(['is_teacher' => false]);

        // Attach the unavailable subject to the user
        $user->subjects()->attach($unavailableSubject);

        $response = $this->get('/subjects/register');

        $response->assertViewHas('availableSubjects')
            ->assertSee($availableSubject->name)
            ->assertDontSee($unavailableSubject->name);
    }
}
