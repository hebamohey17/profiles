<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Resume;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Foundation\Auth\User as Authenticatable;

class ResumePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(Authenticatable $user): bool
    {
        // Admins can view all, users can view their own (handled by query scope)
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(Authenticatable $user, Resume $resume): bool
    {
        // Admins can view all resumes
        if ($user instanceof Admin) {
            return true;
        }

        // Users can only view their own resumes
        return $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(Authenticatable $user): bool
    {
        // Only admins can create resumes (they assign to users)
        return $user instanceof Admin;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(Authenticatable $user, Resume $resume): bool
    {
        // Admins can update all resumes
        if ($user instanceof Admin) {
            return true;
        }

        // Users can only update their own resumes
        return $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(Authenticatable $user, Resume $resume): bool
    {
        // Admins can delete all resumes
        if ($user instanceof Admin) {
            return true;
        }

        // Users can only delete their own resumes
        return $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(Authenticatable $user, Resume $resume): bool
    {
        // Admins can restore all resumes
        if ($user instanceof Admin) {
            return true;
        }

        // Users can only restore their own resumes
        return $user->id === $resume->user_id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(Authenticatable $user, Resume $resume): bool
    {
        // Admins can permanently delete all resumes
        if ($user instanceof Admin) {
            return true;
        }

        // Users can only permanently delete their own resumes
        return $user->id === $resume->user_id;
    }
}
