<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Concerns;

use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Nodifi\Enum\RoleName;
use App\User;
use Illuminate\Support\Collection;

trait FiltersBrokers
{
    public function brokers(User $user, Collection $userIds, ?IntroducerFilterType $introducerFilterType = null): ?Collection
    {
        if ($userIds->isNotEmpty()) {
            return User::query()
                ->accessible($user)
                ->whereIn('id', $userIds)
                ->get();
        }

        if (filled($introducerFilterType)) {
            // If the user is not a GAM they can only see their own deals on the introducer dashboard
            return ! $user->hasRole([RoleName::Admin, RoleName::TenantAppManager, RoleName::GroupAppManager])
                ? collect([$user])
                : null;
        }

        return null;
    }
}
