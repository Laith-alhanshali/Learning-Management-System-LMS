<?php

namespace App\Policies;

use App\Models\File;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FilePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any files.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        // Any authenticated user can view files
        return $user->is_teacher === false || $user->is_teacher === true;
    }

    /**
     * Determine whether the user can view the file.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\File  $file
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, File $file)
    {
        // Any authenticated user can view the file
        return $user->is_teacher === false || $user->is_teacher === true;
    }

    /**
     * Determine whether the user can create files.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Subject  $subject
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user, Subject $subject)
    {
        // Only teachers can create files
        return $user->is_teacher === true;
    }

    /**
     * Determine whether the user can delete the file.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\File  $file
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, File $file)
    {
        // Only teachers can delete files
        return $user->is_teacher === true;
    }
}
