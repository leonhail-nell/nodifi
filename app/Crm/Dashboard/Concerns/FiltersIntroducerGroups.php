<?php

declare(strict_types=1);

namespace App\Crm\Dashboard\Concerns;

use App\Crm\Dashboard\Enums\IntroducerType;
use App\Models\Application\Group;
use Illuminate\Support\Collection;

trait FiltersIntroducerGroups
{
    public function introducerType(): ?IntroducerType
    {
        return $this->enum('introducerType', IntroducerType::class);
    }

    public function introducerGroups(): Collection
    {
        $user = $this->authenticatedUser();
        $brokerGroup = $user->defaultGroupOrFail();

        $introducerGroupIds = $this->filled('introducerGroupIds')
            ? Group::query()
                ->accessible($user)
                ->whereIn('id', $this->input('introducerGroupIds'))
                ->get()
            : null;

        $defaultIntroducerGroupIds = match ($this->introducerType()) {
            IntroducerType::Afx => $brokerGroup->afxGroups(),
            IntroducerType::PrivateIntroducer => $brokerGroup->partnerGroups(),
            default => $brokerGroup->afxGroups()->concat($brokerGroup->partnerGroups()),
        };

        return $introducerGroupIds ?: $defaultIntroducerGroupIds;
    }
}
