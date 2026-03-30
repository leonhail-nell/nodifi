<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Concerns;

use App\Crm\Dashboard\Enums\IntroducerFilterType;
use App\Models\Application\Group;
use App\User;
use Illuminate\Support\Collection;

trait FiltersIntroducerGroups
{
    public function introducerGroups(User $user, ?IntroducerFilterType $introducerType, ?Collection $introducerGroupIds): ?Collection
    {
        if (is_null($introducerType)) {
            return null;
        }

        $brokerGroup = $user->defaultGroupOrFail();

        $introducerGroupIds = filled($introducerGroupIds)
            ? Group::query()
                ->accessible($user)
                ->whereIn('id', $introducerGroupIds)
                ->get()
            : null;

        $defaultIntroducerGroupIds = match ($introducerType) {
            IntroducerFilterType::Afx => $brokerGroup->afxGroups(),
            IntroducerFilterType::PrivateIntroducer => $brokerGroup->partnerGroups(),
            IntroducerFilterType::Both => $brokerGroup->afxGroups()->concat($brokerGroup->partnerGroups()),
        };

        return $introducerGroupIds ?: $defaultIntroducerGroupIds;
    }
}
