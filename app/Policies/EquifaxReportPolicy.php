<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\EquifaxReport;
use App\Nodifi\Enum\RoleName;
use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EquifaxReportPolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole(RoleName::Admin)) {
            return true;
        }

        if (! $user->defaultGroup) {
            return false;
        }

        if ($user->defaultGroup->isEquifaxEnabled() === false) {
            return false;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function view(User $user, EquifaxReport $equifaxReport): bool
    {
        return $equifaxReport->group_id === $user->default_group_id;
    }

    public function create(User $user): bool
    {
        return $user->defaultGroup?->isEquifaxEnabled() === true;
    }

    public function update(User $user, EquifaxReport $equifaxReport): bool
    {
        return $equifaxReport->group_id === $user->default_group_id;
    }

    public function delete(User $user): bool
    {
        return false;
    }

    public function restore(User $user): bool
    {
        return false;
    }

    public function forceDelete(User $user): bool
    {
        return false;
    }
}
