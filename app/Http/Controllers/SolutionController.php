<?php

namespace App\Http\Controllers;

use App\Models\Solution;
use App\Models\Task;
use Illuminate\Http\Request;

class SolutionController extends Controller
{
    // public function show(Solution $solution)
    // {
    //     // $this->authorize('access', $solution);
    //     return view('solutions.show', ['solution' => $solution]);
    // }

    public function show($subject, $task, $solution)
    {
        // Assuming you need to authorize the user
        // $this->authorize('access', Solution::find($solution));
        $this->authorize('access', $solution);
        return view('solutions.show', ['solution' => $solution]); //Solution::find($solution->id)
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
        // dd($solution);
        // $solution = Solution::findOrFail($solution);
        // Assuming you have a validation rule for evaluation points (you can adjust as needed)
        $this->authorize('access', $solution);
        $request->validate([
            'evaluation_points' => 'required|integer',
        ]);

        $solution->update([
            'evaluation_points' => $request->evaluation_points,
        ]);

        return redirect()->route('subjects.tasks.solutions.show', ['subject' => $subject, 'task' => $task, 'solution' => $solution->id])->with('success', 'Evaluation updated successfully');
    }
}
