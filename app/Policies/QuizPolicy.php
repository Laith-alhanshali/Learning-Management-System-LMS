<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\Subject;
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

    public function viewAny(User $user, Subject $subject)
    {
        // Any authenticated user can view quizzes
        return $user->is_teacher || $subject->students->contains($user);
    }

    public function view(User $user, Quiz $quiz)
    {
        return $this->access($user, $quiz);
    }

    public function create(User $user, Subject $subject)
    {
        // Only teachers can create quizzes
        return $user->is_teacher && $user->id === $subject->user_id;
    }

    public function update(User $user, Quiz $quiz)
    {
        // Only the teacher who owns the subject can update the quiz
        return $user->is_teacher && $user->id === $quiz->subject->user_id;
    }

    public function delete(User $user, Quiz $quiz)
    {
        // Only the teacher who owns the subject can delete the quiz
        return $user->is_teacher && $user->id === $quiz->subject->user_id;
    }

    public function access(User $user, Quiz $quiz)
    {
        if ($user->is_teacher) {
            // Teachers can only access quizzes associated with their subjects
            return $user->id === $quiz->subject->user_id;
        }

        // Students can access quizzes associated with subjects they are enrolled in
        return $user->subjects->contains($quiz->subject);
    }

    public function edit(User $user, Quiz $quiz)
    {
        // Only allow teachers who own the subject to edit the quiz
        return $user->is_teacher && $user->id === $quiz->subject->user_id;
    }
}
