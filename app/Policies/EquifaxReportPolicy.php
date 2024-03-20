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

    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole(RoleName::Admin)) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user)
    {
        return false;
    }

    public function view(User $user, EquifaxReport $equifaxReport)
    {
        return $equifaxReport->user_id === $user->id;
    }

    public function create(User $user)
    {
        return $user->defaultGroup?->isEquifaxEnabled() === true;
    }

    public function update(User $user, EquifaxReport $equifaxReport)
    {
        return $equifaxReport->user_id === $user->id;
    }

    public function delete(User $user)
    {
        return false;
    }

    public function restore(User $user)
    {
        return false;
    }

    public function forceDelete(User $user)
    {
        return false;
    }
}
