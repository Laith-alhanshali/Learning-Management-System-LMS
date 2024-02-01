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
    public function index()
    {
        // $subjects = Subject::all();

        return view('subjects.list', [
            'subjects' => Auth::user()->subjects, // select the subject that belong to this authenticated user
        ]);
    }

    public function show(Subject $subject)
    {
        // $subject = Subject::findOrFail($id);
        $this->authorize('access', $subject); // only if this is true, continue to the view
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
        // Subject::create($request->validated());
        Auth::user()->subjects()->create($request->validated());
        // return view('subjects.show'); // shows the subjects/show.blade.php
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
        return redirect('/subjects');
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
        $subjectId = $request->input('subject_id'); // Assuming 'subject_id' is the name of the form field
        Auth::user()->subjects()->attach($subjectId);

        return redirect()->route('subjects.show', ['subject' => $subjectId])
            ->with('success', 'You have successfully registered for the subject.');
    }
}
