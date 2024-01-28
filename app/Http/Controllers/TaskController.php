<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Subject;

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
    public function store(Subject $subject, StoreTaskRequest $request)// these parameters come from the url
    {
        $this->authorize('access', $subject);
        $subject->tasks()->create($request->validated());
        return redirect()->route('subjects.show', ['subject' =>$subject->id]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        $this->authorize('access', $task);
        return view('tasks.show', ['task' => $task]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $this->authorize('access', $task);
        return view('tasks.edit', ['task' => $task]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTaskRequest $request, Task $task)
    {
        $task->update($request->validated());
        return redirect()->route('subjects.show', ['subject' => $task->subject_id]);
        // ('subjects.show', ['subject' => $task->subject_id]); check the php artisan route:list to know what is needed and how to use.
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $this->authorize('access', $task);
    }
}
