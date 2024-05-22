<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    public function access(User $user, Task $task)
    {
        // Check if the task has a subject associated with it
        if ($task->subject) {
            // Allow access if the user is the owner of the subject or a student enrolled in that subject
            return $user->id === $task->subject->user_id || $user->subjects->contains($task->subject);
        }

        // If the task does not have a subject, deny access
        return false;
    }

    public function edit(User $user, Task $task)
    {
        // Check if the task has a subject associated with it
        if ($task->subject) {
            // Allow access if the user is the owner of the subject or a student enrolled in that subject
            return $user->id === $task->subject->user_id;
        }

        // If the task does not have a subject, deny access
        return false;
    }

    public function delete(User $user, Task $task)
    {
        // Assuming the user can delete the task if they are the teacher of the subject
        return $user->id === $task->subject->user_id;
    }
}
