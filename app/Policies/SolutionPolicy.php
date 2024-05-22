<?php

namespace App\Policies;

use App\Models\Solution;
use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SolutionPolicy
{
    /**
     * Create a new policy instance.
     */
    use HandlesAuthorization;
    public function __construct()
    {
        //
    }
    public function access(User $user, Solution $solution)
    {
        // Assuming the Solution has a task and the task has a subject
        $subject = $solution->task->subject;

        // Check if the user has access to the subject of the task associated with the solution
        return $user->id === $subject->user_id;
    }

    public function create(User $user, Task $task)
    {
        // Check if the user is not the owner of the subject
        return $user->id !== $task->subject->user_id;
    }

    public function view(User $user, Solution $solution)
    {
        $subject = $solution->task->subject;
        // Check if the user is the owner of the subject or the submitter of the solution
        return $user->id === $subject->user_id || $user->email === $solution->submitter_email;
    }

    public function upload(User $user, Solution $solution)
    {
        // Only students (not the teacher) should be able to upload a solution
        return $user->is_teacher === false;
    }
}
