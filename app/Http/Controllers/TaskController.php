<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Subject;

use function Laravel\Prompts\confirm;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Subject $subject)
    {
        // Assuming there's a relationship between Subject and Task
        // Adjust the relationship method and view accordingly

        $tasks = $subject->tasks;

        return view('subjects.tasks', compact('subject', 'tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Subject $subject)
    {
        $this->authorize('access', $subject);
        return view('tasks.create', ['subject' => $subject]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Subject $subject, StoreTaskRequest $request) // these parameters come from the url
    {
        $this->authorize('access', $subject);
        $subject->tasks()->create($request->validated());
        return redirect()->route('subjects.show', ['subject' => $subject->id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        $this->authorize('access', $task);
        $subject = $task->subject;
        return view('tasks.show', compact('task', 'subject'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $this->authorize('access', $task);
        $subject = $task->subject;
        return view('tasks.edit', compact('task', 'subject'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTaskRequest $request, Task $task)
    {
        dd($request);
        $task->update($request->validated());
        return redirect()->route('subjects.show', ['subject' => $task->subject_id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('access', $task);
        $subject = $task->subject;
        $tasks = $subject->tasks;
        $task->delete();
        session()->flash('success', 'Task deleted successfully.');
        return view('subjects.tasks', compact('subject', 'tasks'));
        // return redirect()->route('subjects.tasks', compact('subject', 'task'))->with('success', 'Task and its solutions have been deleted successfully.');
    }
}
