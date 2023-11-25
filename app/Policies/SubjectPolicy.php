<?php

namespace App\Policies;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class SubjectPolicy
{
    use HandlesAuthorization;

    /**
     * can an authenticated user access a specific subject?
     *
     */

    public function access(User $user, Subject $subject)
    {
        return $user->id === $subject->user_id;
    }
}
