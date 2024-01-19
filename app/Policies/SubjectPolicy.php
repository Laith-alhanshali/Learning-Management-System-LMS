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
        if ($user->is_teacher) {
            // Teachers can only access their own subjects
            return $user->id === $subject->teacher->id;
        }

        // Students can access subjects assigned to them, and can register for non-assinged subjects
        return true;
    }
}
