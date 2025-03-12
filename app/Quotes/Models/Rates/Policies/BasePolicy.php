<?php

declare(strict_types=1);

namespace App\Quotes\Models\Rates\Policies;

use App\Nodifi\Enum\RoleName;
use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;

abstract class BasePolicy
{
    use HandlesAuthorization;

    public function before(User $user, string $ability): ?bool
    {
        if ($user->hasRole(RoleName::Admin)) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasRole(RoleName::TenantAppManager);
    }

    public function view(User $user): bool
    {
        return $user->hasRole(RoleName::TenantAppManager);
    }

    public function update(User $user): bool
    {
        return $user->hasRole(RoleName::TenantAppManager);
    }

    public function restore(User $user): bool
    {
        return $user->hasRole(RoleName::TenantAppManager);
    }
}
