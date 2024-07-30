<?php

namespace App\Policies;

use App\Nodifi\Enum\RoleName;
use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;

abstract class BasePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function view(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function update(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function delete(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function restore(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }

    public function forceDelete(User $user): bool
    {
        return $user->hasRole(RoleName::Admin);
    }
}
