<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Resources\UserResource;
use App\Enums\UserRole;

class UserController extends Controller
{
    public function index()
    {
        return UserResource::collection(
            User::query()->latest()->paginate(5)
        );
    }

    public function managers()
    {
        return User::query()
            ->where('role', UserRole::MANAGER)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }

    public function assignees()
    {
        $user = auth()->user();

        // if (! $user->isAdmin() && ! $user->isManager()) abort(403);

        return User::query()
            ->where('role', 'user')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }
}