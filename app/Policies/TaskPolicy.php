<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    public function access(User $user, Task $task)
    {
        // Allow access if the user is the owner of the subject or a student enrolled in that subject
        return $user->id === $task->subject->user_id || $user->subjects->contains($task->subject);
    }
}
