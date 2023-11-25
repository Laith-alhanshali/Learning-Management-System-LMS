<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    public function access(User $user, Task $task)
    {
        return $user->id === $task->subject->user_id;
    }
}
