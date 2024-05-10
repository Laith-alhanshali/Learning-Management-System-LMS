<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;

class QuizPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function access(User $user, Quiz $quiz)
    {
        if ($user->is_teacher) {
            // Teachers can only access quizzes associated with their subjects
            return $user->id === $quiz->subject->teacher->id;
        }

        // Students can access quizzes associated with subjects they are enrolled in
        return $user->subjects->contains($quiz->subject);
    }
}
