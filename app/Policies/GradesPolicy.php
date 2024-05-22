<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;

class GradesPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function view(User $user, Quiz $quiz)
    {
        // Authorize if the user is a teacher of the subject or a student enrolled in the subject
        return $user->id === $quiz->subject->user_id || $quiz->subject->students->contains($user);
    }

    public function viewAny(User $user)
    {
        // Authorize if the user is authenticated
        return $user->is_authenticated;
    }
}
