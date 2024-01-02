<?php

namespace App\Http\Controllers;

use App\Models\Solution;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SolutionController extends Controller
{
    public function store(Request $request, $subject, $task)
    {
        $request->validate([
            'comment' => 'required|string',
            'file' => 'required|mimes:pdf,doc,docx,zip,rar|max:10240',
        ]);
        $task = Task::findOrFail($task);
        $subject = Task::findOrFail($subject);
        // Get the authenticated user
        $user = auth()->user();

        // Store the uploaded file
        $file = $request->file('file');
        $filePath = $file->storeAs('solution_files', $file->getClientOriginalName(), 'public');

        // Create a new solution
        $solution = Solution::create([
            'task_id' => $task->id,
            'description' => $request->comment,
            'submitter_name' => $user->name,
            'submitter_email' => $user->email,
            'file_path' => $filePath,
        ]);
        return redirect()->route('tasks.show', ['subject' => $subject->id, 'task' => $task->id])->with('success', 'Solution uploaded successfully!');
    }


    public function show($subject, $task, $solution)
    {
        $taskModel = $solution->task;

        return view('solutions.show', [
            'task' => $taskModel,
            'solution' => $solution,
        ]);
    }


    public function evaluate($subject, $task, $solution)
    {
        // Assuming you have a relationship named 'task' in your Solution model
        $this->authorize('access', $solution);
        $taskModel = Task::findOrFail($task);
        return view('solutions.evaluate', [
            'task' => $taskModel,
            'solution' => $solution,
        ]);
    }

    public function update(Request $request, $subject, $task, $solution)
    {
        $this->authorize('access', $solution);
        $request->validate([
            'evaluation_points' => 'required|integer',
        ]);

        $solution->update([
            'evaluation_points' => $request->evaluation_points,
        ]);

        return redirect()->route('subjects.tasks.solutions.show', ['subject' => $subject, 'task' => $task, 'solution' => $solution->id])->with('success', 'Evaluation updated successfully');
    }

    public function upload(Request $request, $subject, $task, $solution)
    {
        $request->validate([
            'file' => 'required|mimes:pdf,doc,docx,zip,rar|max:10240',
        ]);

        if ($request->hasFile('file')) {
            // Store the uploaded file
            $file = $request->file('file');
            $filePath = $file->storeAs('solution_files', $file->getClientOriginalName(), 'public');

            // Update the solution with the file path and submission date
            $solution->update([
                'file_path' => $filePath,
                'submission_date' => Carbon::now(), // Set the submission date to the current timestamp
            ]);

            // Redirect back to the show page with a success message
            return redirect()
                ->route('subjects.tasks.solutions.show', ['subject' => $subject, 'task' => $task, 'solution' => $solution->id])
                ->with('success', 'File uploaded successfully');
        } else {
            return response()->json(['message' => 'File upload failed'], 500);
        }
    }
}
