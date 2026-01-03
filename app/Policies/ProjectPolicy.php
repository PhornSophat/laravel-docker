<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Determine if the user can view the project.
     * - Admin can view all projects
     * - Manager can view their own projects
     * - Staff can view projects that have tasks assigned to them
     */
    public function view(User $user, Project $project): bool
    {
        // Admin can view everything
        if ($user->hasRole('admin')) {
            return true;
        }

        // Manager can view their own projects
        if ($user->hasRole('manager')) {
            return $project->created_by === $user->id;
        }

        // Staff can view projects where they have assigned tasks
        if ($user->hasRole('staff')) {
            return $project->tasks()->where('assigned_to', $user->id)->exists();
        }

        return false;
    }

    /**
     * Determine if the user can view any projects.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can create projects.
     * Only managers and admins can create projects.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('manager');
    }

    /**
     * Determine if the user can update the project.
     * Only the project creator (manager) or admin can update.
     */
    public function update(User $user, Project $project): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('manager')) {
            return $project->created_by === $user->id;
        }

        return false;
    }

    /**
     * Determine if the user can delete the project.
     * Only the project creator (manager) or admin can delete.
     */
    public function delete(User $user, Project $project): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('manager')) {
            return $project->created_by === $user->id;
        }

        return false;
    }
}
