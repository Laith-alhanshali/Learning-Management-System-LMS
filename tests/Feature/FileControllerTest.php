<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
use App\Models\User;
use App\Models\Subject;
use App\Models\File;
use Illuminate\Support\Facades\Storage;

class FileControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $teacher;
    protected $student;
    protected $subject;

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
    }

    /** @test */
    public function teacher_can_view_files()
    {
        $this->actingAs($this->teacher);

        $response = $this->get(route('subjects.files.index', $this->subject));

        $response->assertStatus(200);
        $response->assertViewIs('subjects.files');
    }

    /** @test */
    public function student_can_view_files()
    {
        $this->actingAs($this->student);

        $response = $this->get(route('subjects.files.index', $this->subject));

        $response->assertStatus(200);
        $response->assertViewIs('subjects.files');
    }

    /** @test */
    public function teacher_can_upload_file()
    {
        $this->actingAs($this->teacher);

        $response = $this->post(route('subjects.files.store', $this->subject), [
            'file' => UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf'),
        ]);

        $response->assertRedirect(route('subjects.files.index', $this->subject));
        $response->assertSessionHas('success', 'File uploaded successfully.');

        // Retrieve the file record from the database
        $file = $this->subject->files()->first();

        // Assert that the file record exists and the name matches
        $this->assertNotNull($file);
        $this->assertEquals('document.pdf', $file->name);

        // Assert that the file path starts with 'files/'
        $this->assertStringStartsWith('files/', $file->path);
    }


    /** @test */
    public function student_cannot_upload_file()
    {
        $this->actingAs($this->student);

        $response = $this->post(route('subjects.files.store', $this->subject), [
            'file' => UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf'),
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function guest_cannot_upload_file()
    {
        $response = $this->post(route('subjects.files.store', $this->subject), [
            'file' => UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf'),
        ]);

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function teacher_can_download_file()
    {
        $this->actingAs($this->teacher);

        $file = File::factory()->create([
            'subject_id' => $this->subject->id,
            'path' => 'files/document.pdf',
        ]);

        Storage::put('files/document.pdf', 'File content');

        $response = $this->get(route('files.download', $file));

        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition', 'attachment; filename=document.pdf');
    }

    /** @test */
    public function teacher_can_view_file()
    {
        $this->actingAs($this->teacher);

        $fileName = 'document.pdf';
        $filePath = 'files/' . $fileName;

        $file = File::factory()->create([
            'subject_id' => $this->subject->id,
            'path' => $filePath,
            'name' => $fileName,
        ]);

        Storage::put($filePath, 'File content');

        $response = $this->get(route('files.show', $file->id));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/octet-stream');
        $response->assertHeader('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }

    /** @test */
    public function teacher_can_delete_file()
    {
        $this->actingAs($this->teacher);

        $file = File::factory()->create([
            'subject_id' => $this->subject->id,
            'path' => 'files/document.pdf',
        ]);

        Storage::put('files/document.pdf', 'File content');

        $response = $this->delete(route('subjects.files.destroy', [$this->subject, $file]));

        $response->assertSessionHas('success', 'File deleted successfully.');

        Storage::disk('public')->assertMissing('files/document.pdf');
        $this->assertDatabaseMissing('files', ['id' => $file->id]);
    }

    /** @test */
    public function student_cannot_upload_files()
    {
        $this->actingAs($this->student);

        $response = $this->post(route('subjects.files.store', $this->subject), [
            'file' => UploadedFile::fake()->create('document.pdf', 1000, 'application/pdf'),
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('files', ['name' => 'document.pdf']);
    }

    /** @test */
    public function student_cannot_delete_files()
    {
        $this->actingAs($this->student);

        $file = File::factory()->create([
            'subject_id' => $this->subject->id,
            'path' => 'files/document.pdf',
        ]);

        $response = $this->delete(route('subjects.files.destroy', [$this->subject, $file]));

        $response->assertStatus(403);
        $this->assertDatabaseHas('files', ['id' => $file->id]);
    }
}
