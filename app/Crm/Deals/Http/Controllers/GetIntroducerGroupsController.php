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

        return $brokerGroup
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
            ->get()
            ->map(fn ($introducerGroup) => IntroducerGroupData::fromGroup($introducerGroup, $brokerGroup))
            ->sortBy->name
            ->values();
    }
}
