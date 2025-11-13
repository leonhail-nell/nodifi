<?php

declare(strict_types=1);

namespace App\Crm\Policies;

use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\RoleName;
use App\User;

abstract class CrmEntityPolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole([RoleName::Admin, RoleName::TenantAppManager])) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Individual|Organisation|Collection $crmEntity): bool
    {
        return filled($user->defaultGroup) && $user->defaultGroup->id === $crmEntity->owningBrokerGroup->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Individual|Organisation|Collection $crmEntity): bool
    {
        return $this->view($user, $crmEntity);
    }
}
