<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\IntroducerUserData;
use App\Crm\Deals\Http\Requests\GetIntroducerUsersRequest;
use App\Models\Crm\Organisation;

final readonly class GetIntroducerUsersController
{
    public function __invoke(GetIntroducerUsersRequest $request)
    {
        $brokerGroup = $request
            ->authenticatedUser()
            ->defaultGroupOrFail();

        $introducerGroup = $brokerGroup
            ->partners()
            ->where(fn ($q1) => $q1
                // Introducers that don't have an organisation but are
                // attached to an individual are sole traders.
                ->where(fn ($q2) => $q2
                    ->whereDoesntHave('introducerOrganisations', fn ($q3) => $q3
                        ->notArchived()
                        ->where('owning_broker_group_id', $brokerGroup->id)
                    )
                    ->whereHas('users', fn ($q3) => $q3
                        ->whereHas('individuals', fn ($q4) => $q4
                            ->notArchived()
                            ->where('owning_broker_group_id', $brokerGroup->id)
                        )
                    )
                )
                // Introducers that have an organisation are introducers.
                ->orWhereHas('introducerOrganisations', fn ($q1) => $q1
                    ->notArchived()
                    ->where('owning_broker_group_id', $brokerGroup->id)
                )
            )
            ->where('id', $request->string('groupId'))
            ->first();

        return $introducerGroup
            ?->users
            ->map(fn ($user) => IntroducerUserData::fromUser($user, $brokerGroup))
            ->sortBy->name
            ->values() ?: collect();
    }
}
