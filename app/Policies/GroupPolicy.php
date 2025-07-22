<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\Group;
use App\Nodifi\Enum\RoleName;
use App\User;

class GroupPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole([RoleName::Admin, RoleName::TenantAppManager]);
    }

    public function view(User $user, Group $group): bool
    {
        if ($user->hasRole([RoleName::Admin, RoleName::TenantAppManager])) {
            return true;
        }

        return Group::query()
            ->accessible($user)
            ->where('id', $group->id)
            ->exists();
    }

    public function create(User $user): bool
    {
        return $user->hasRole([
            RoleName::Admin,
            RoleName::TenantAppManager,
        ]);
    }

    public function update(User $user, Group $group): bool
    {
        return $user->hasRole([
            RoleName::Admin,
            RoleName::TenantAppManager,
            RoleName::GroupAppManager,
        ]) && $this->view($user, $group);
    }

    public function delete(User $user, Group $group): bool
    {
        return $user->hasRole(RoleName::TenantAppManager);
    }
}
