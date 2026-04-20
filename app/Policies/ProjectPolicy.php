<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Project;

class ProjectPolicy
{
    public function view(User $user, Project $project)
    {
        // Admin sees all
        if ($user->isAdmin()) {
            return true;
        }

        // Manager sees owned projects
        if ($user->isManager() && $project->owner_id === $user->id) {
            return true;
        }

        // User sees projects where he has assigned tasks
        return $project->tasks()
            ->where('assigned_to', $user->id)
            ->exists();
    }

    public function create(User $user)
    {
        return $user->isAdmin() || $user->isManager();
    }

    public function update(User $user, Project $project)
    {
        return $user->isAdmin()
            || ($user->isManager() && $project->owner_id === $user->id);
    }

    public function delete(User $user, Project $project)
    {
        return $this->update($user, $project);
    }
}
