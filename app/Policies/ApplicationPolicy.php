<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Nodifi\Enum\RoleName;
use App\User;

class ApplicationPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole([RoleName::Admin, RoleName::TenantAppManager])) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, ?Application $application): bool
    {
        if (is_null($application)) {
            return false;
        }

        $groupIds = [$application->group_id];

        if (filled($application->referredBy)) {
            $groupIds[] = $application->referredBy->default_group_id;
        }

        if ($user->hasRole([
            RoleName::GroupAppManager,
            RoleName::GroupAppSupport,
            RoleName::GroupAppViewer,
        ]) && $user->groups->whereIn('id', $groupIds)->isNotEmpty()) {
            return true;
        }

        if (
            $application->owner?->is($user)
            || $application->referredBy?->is($user)
        ) {
            return true;
        }

        return $application->accessibleToUser($user);
    }

    public function create(User $user, ?User $owner = null, ?Group $group = null): bool
    {
        if (is_null($owner) || is_null($group)) {
            return false;
        }

        if ($user->hasRole([
            RoleName::GroupAppManager,
            RoleName::GroupAppSupport,
        ]) && $user->groups->contains('id', $group->id)) {
            return true;
        }

        if ($user->id === $owner->id
            && $user->groups->contains('id', $group->id)) {
            return true;
        }

        return false;
    }

    public function update(User $user, ?Application $application): bool
    {
        if (is_null($application)) {
            return false;
        }

        if ($user->hasRole([
            RoleName::GroupAppManager,
            RoleName::GroupAppSupport,
        ]) && $user->groups->contains('id', $application->group_id)) {
            return true;
        }

        if ($user->id === $application->owner_user_id || $application->isCoPilotReferredBy($user)) {
            return true;
        }

        return $application->accessibleToUser($user);
    }

    public function delete(User $user, ?Application $application): bool
    {
        return false;
    }

    public function restore(User $user, ?Application $application): bool
    {
        return false;
    }

    public function forceDelete(User $user, ?Application $application): bool
    {
        return false;
    }
}
