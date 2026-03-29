<?php

namespace App\Http\Controllers;

use App\Models\Solution;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\Http;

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

        $this->authorize('create', [Solution::class, $task]);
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
            'submission_date' => Carbon::now(), // Add the submission date
        ]);
        return redirect()->route('tasks.show', ['subject' => $subject->id, 'task' => $task->id])->with('success', 'Solution uploaded successfully!');
    }


    public function show($solution)
    {
        $this->authorize('view', $solution);
        $taskModel = $solution->task;
        $subject = $solution->task->subject;
        return view('solutions.show', [
            'task' => $taskModel,
            'solution' => $solution,
            'subject' => $subject,
        ]);
    }


    public function evaluate($subject, $task, $solution)
    {
        // Assuming you have a relationship named 'task' in your Solution model
        $this->authorize('access', $solution);
        $taskModel = Task::findOrFail($task);
        $subject = $solution->task->subject;
        return view('solutions.evaluate', [
            'task' => $taskModel,
            'solution' => $solution,
            'subject' => $subject
        ]);
    }

    public function update(Request $request, Solution $solution)
    {
        // Validate the request
        $request->validate([
            'evaluation_points' => 'required|integer',
        ]);

        // Update the solution
        $solution->update([
            'evaluation_points' => $request->evaluation_points,
        ]);

        // Store success message in the session
        return redirect()->route('solutions.show', ['solution' => $solution->id])
            ->with('success', 'Grade submitted successfully');
    }

    public function upload(Request $request, $subject, $task, $solution)
    {
        $this->authorize('upload', $solution);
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
                'submission_date' => now()->format('Y-m-d H:i'), // Format the submission date
            ]);

            // Redirect back to the show page with a success message
            return redirect()
                ->route('solutions.show', ['subject' => $subject, 'task' => $task, 'solution' => $solution->id])
                ->with('success', 'File uploaded successfully');
        } else {
            return response()->json(['message' => 'File upload failed'], 500);
        }
    }

    public function compile(Request $request)
    {
        $response = Http::post('https://api.jdoodle.com/v1/execute', [
            'clientId' => env('JDOODLE_CLIENT_ID'),
            'clientSecret' => env('JDOODLE_CLIENT_SECRET'),
            'script' => $request->cpp_code,
            'language' => 'cpp',
            'versionIndex' => '0',
        ]);

        if ($response->successful()) {
            return response()->json([
                'output' => $response->json('output'),
                'error' => $response->json('statusCode') !== 200 ? $response->json('output') : null,
            ]);
        } else {
            return response()->json([
                'error' => 'Failed to compile the code. Please try again.',
            ], 500);
        }
    }
}
