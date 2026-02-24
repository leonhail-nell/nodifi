<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\IntroducerUserData;
use App\Crm\Deals\Http\Requests\GetIntroducerUsersRequest;

final readonly class GetIntroducerUsersController
{
    public function __invoke(GetIntroducerUsersRequest $request)
    {
        $brokerGroup = $request
            ->authenticatedUser()
            ->defaultGroupOrFail();

        $afxGroup = match (true) {
            $brokerGroup->referralHub?->available => $brokerGroup->referralHub
                ->agreements
                ->filter->isActive()
                ->values()
                ->map->group
                ->first->hasKey($request->input('groupId')),
            default => null,
        };

        $introducerGroup = $brokerGroup
            ->partners
            // A partner exists in this CRM if it has organisations or
            // individuals attached to it.
            ->filter(fn ($introducerGroup) => $introducerGroup->introducerOrganisationForBrokerGroup($brokerGroup)?->isNotArchived()
                || $introducerGroup->introducerIndividualsForBrokerGroup($brokerGroup)->filter->isNotArchived()->isNotEmpty())
            ->first->hasKey($request->input('groupId'));

        return ($introducerGroup ?: $afxGroup)
            ?->users
            ->map(fn ($user) => IntroducerUserData::fromUser($user, $brokerGroup))
            ->sortBy->name
            ->values() ?: collect();
    }
}
