<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\UserRole;

class TaskPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Task $task): bool
    {
            if ($user->role === UserRole::SUPERVISOR) {
            return $task->created_by === $user->id;
            }

        return $user->role === UserRole::EMPLOYEE
            && $task->assigned_to === $user->id;


    }
            
    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {

           return $user->role === UserRole::SUPERVISOR;
           
            
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Task $task): bool
    {
        if ($user->role === UserRole::SUPERVISOR) {
            return $task->created_by === $user->id;
            }

        return $user->role === UserRole::EMPLOYEE
            && $task->assigned_to === $user->id;
        }
    /**
     * Determine whether the user can assign that task.
     */
    public function assign(User $user, Task $task): bool
    {
        if ($user->role === UserRole::SUPERVISOR) {
            return $task->created_by === $user->id;
            }

            return false;

    }
    /**
     * Determine whether the user can update the status of that task.
     */
    public function updateStatus(User $user, Task $task): bool
    {
        if ($user->role === UserRole::EMPLOYEE) {
            return $task->assigned_to === $user->id;
            }

            return false;

    }
    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->role === UserRole::SUPERVISOR && $task->created_by === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Task $task): bool
    {
        return $user->role === UserRole::SUPERVISOR && $task->created_by === $user->id;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Task $task): bool
    {
        return $user->role === UserRole::SUPERVISOR && $task->created_by === $user->id;
    }
}
