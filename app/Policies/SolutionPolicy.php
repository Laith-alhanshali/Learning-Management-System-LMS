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
}
