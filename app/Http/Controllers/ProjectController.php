<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubjectFormRequest;
use App\Models\Subject;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session as FacadesSession;
use Illuminate\Validation\Rule;
use PhpParser\Node\NullableType;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->query('sort', 'default');

        switch ($sort) {
            case 'name':
                $subjects = Subject::orderBy('name')->get();
                break;
            default:
                $subjects = Auth::user()->subjects;
                break;
        }

        return view('subjects.list', [
            'subjects' => $subjects,
        ]);
    }

    public function show(Subject $subject)
    {
        $this->authorize('access', $subject);
        return view('subjects.show', [
            'subject' => $subject,
        ]);
    }

    public function create()
    {
        return view('subjects.create'); // shows the subjects/show.blade.php
    }

    public function store(SubjectFormRequest $request)
    {
        Auth::user()->subjects()->create($request->validated());
        return redirect('/subjects');
    }

    public function edit(Subject $subject) //$id comes from the end point in the router, which comes from the url, which comes from the edit button
    {
        // $subject = Subject::findOrFail($id);
        $this->authorize('access', $subject);
        return view('subjects.edit', [
            'subject' => $subject,
        ]); // shows the subjects/show.blade.php
    }

    public function update(Subject $subject, Request $request)
    {
        $validated_data = $request->validate([
            'name' => 'required',
            'subject_code' => [
                'required',
                'regex:/^IP-\d{3}[A-Za-z]{3}$/',
                Rule::unique('subjects')->ignore($subject->id),
            ],
            'credit_value' => 'required|integer',
            'image_url' => 'nullable|url',
        ]);

        // Update the description with the content from TinyMCE
        $validated_data['description'] = $request->input('editor_description');

        $this->authorize('access', $subject);
        $subject->update($validated_data);
        return view('subjects.show', ['subject' => $subject]);
    }

    public function destroy(Subject $subject)
    {
        // $subject = Subject::find($id);
        $this->authorize('access', $subject);
        $subject->delete();
        return redirect('/subjects');
    }

    public function drop(Subject $subject)
    {
        // Add logic to detach the current user from the subject
        Auth::user()->subjects()->detach($subject);

        return redirect('/subjects')->with('info', 'Subject dropped successfully.');
    }

    public function showRegisterForm()
    {
        $availableSubjects = Subject::whereNotIn('id', auth()->user()->subjects->pluck('id'))->get();

        return view('subjects.register', ['availableSubjects' => $availableSubjects]);
    }


    public function registerSubject(Request $request)
    {
        $subjectId = $request->input('subject_id');
        $studentId = $request->input('student_id', auth()->id()); // Use authenticated user's ID if student_id is not provided

        // Attach the student to the subject
        $subject = Subject::findOrFail($subjectId);

        if (!$subject->students()->where('user_id', $studentId)->exists()) {
            $subject->students()->attach($studentId);
        }

        return redirect('/subjects')->with('success', 'Student has been successfully registered for the subject.');
    }
}
