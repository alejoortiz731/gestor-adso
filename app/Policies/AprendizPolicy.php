<?php

namespace App\Policies;

use App\Models\Aprendiz;
use App\Models\User;

class AprendizPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'instructor', 'aprendiz']);
    }

    public function view(User $user, ?Aprendiz $aprendiz = null): bool
    {
        return in_array($user->role, ['admin', 'instructor', 'aprendiz']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'instructor']);
    }

    public function update(User $user, ?Aprendiz $aprendiz = null): bool
    {
        return in_array($user->role, ['admin', 'instructor']);
    }

    public function delete(User $user, ?Aprendiz $aprendiz = null): bool
    {
        return $user->role === 'admin';
    }
}