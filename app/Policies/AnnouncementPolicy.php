<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function access(User $user, Announcement $announcement)
    {
        // Check if the user is the owner of the subject related to the announcement
        $isOwner = $user->id === $announcement->subject->user_id;

        // Check if the user is enrolled in the subject
        $isEnrolled = $user->subjects->contains('id', $announcement->subject_id);

        return true;$isOwner || $isEnrolled;
    }
}
