<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Determine if the user can view the task.
     * - Admin can view all tasks
     * - Manager can view tasks in their projects
     * - Staff can only view tasks assigned to them
     */
    public function view(User $user, Task $task): bool
    {
        // Admin can view everything
        if ($user->hasRole('admin')) {
            return true;
        }

        // Manager can view tasks in their projects
        if ($user->hasRole('manager')) {
            return $task->project->created_by === $user->id;
        }

        // Staff can only view tasks assigned to them
        if ($user->hasRole('staff')) {
            return $task->assigned_to === $user->id;
        }

        return false;
    }

    /**
     * Determine if the user can view any tasks.
     */
    public function viewAny(User $user): bool
    {
        // All authenticated users can view the task list (filtered by policy)
        return true;
    }

    /**
     * Determine if the user can create tasks.
     * Only managers and admins can create tasks.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('manager');
    }

    /**
     * Determine if the user can update the task.
     * - Admin can update all tasks
     * - Manager can update tasks in their projects
     * - Staff cannot update task details
     */
    public function update(User $user, Task $task): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('manager')) {
            return $task->project->created_by === $user->id;
        }

        return false;
    }

    /**
     * Determine if the user can update task status.
     * - Staff can update status of tasks assigned to them
     * - Manager can update status of tasks in their projects
     * - Admin can update any task status
     */
    public function updateStatus(User $user, Task $task): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('manager')) {
            return $task->project->created_by === $user->id;
        }

        // Staff can only update status of their assigned tasks
        if ($user->hasRole('staff')) {
            return $task->assigned_to === $user->id;
        }

        return false;
    }

    /**
     * Determine if the user can delete the task.
     * Only managers (of the project) and admins can delete tasks.
     */
    public function delete(User $user, Task $task): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        if ($user->hasRole('manager')) {
            return $task->project->created_by === $user->id;
        }

        return false;
    }
}
