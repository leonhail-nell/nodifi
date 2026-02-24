<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\IntroducerGroupData;
use Illuminate\Http\Request;

final readonly class GetIntroducerGroupsController
{
    public function __invoke(Request $request)
    {
        $brokerGroup = $request
            ->authenticatedUser()
            ->defaultGroupOrFail();

        $afxGroups = match (true) {
            $brokerGroup->referralHub?->available => $brokerGroup->referralHub
                ->agreements
                ->filter->isActive()
                ->values()
                ->map->group
                ->map(fn ($group) => IntroducerGroupData::fromGroup($group, $brokerGroup)->afx()),
            default => collect(),
        };

        $partnerGroups = $brokerGroup
            ->partners
            // A partner exists in this CRM if it has organisations or
            // individuals attached to it.
            ->filter(fn ($introducerGroup) => $introducerGroup->introducerOrganisationForBrokerGroup($brokerGroup)?->isNotArchived()
                || $introducerGroup->introducerIndividualsForBrokerGroup($brokerGroup)->filter->isNotArchived()->isNotEmpty())
            ->values()
            ->map(fn ($introducerGroup) => IntroducerGroupData::fromGroup($introducerGroup, $brokerGroup));

        return $afxGroups
            ->concat($partnerGroups)
            ->sortBy->name
            ->values();
    }
}
