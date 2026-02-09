<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Http\Requests\GetIntroducerApplicableOrganisationsRequest;
use App\Crm\Organisations\Data\Responses\ApplicableEntityData;
use App\Enums\Platform;
use App\Models\Crm\Individual;

class GetIntroducerApplicableOrganisationsController
{
    public function __invoke(
        GetIntroducerApplicableOrganisationsRequest $request,
        Individual $individual,
    ) {
        // Get IDs of organisations already attached to the individual
        // via introducer group.
        $attachedOrganisationIds = $individual
            ->introducerUsers
            ->map->defaultGroup
            ->filter()->values()
            ->flatMap->introducerOrganisations
            ->pluck('id');

        return ApplicableEntityData::collection($request
            ->authenticatedUser()
            ->defaultGroupOrFail()
            ->organisations()
            ->notArchived()
            ->whereNotIn('id', $attachedOrganisationIds)
            ->whereHas(
                'introducerGroup',
                fn ($query) => $query->where('platform', Platform::IntroducerPortal)
            )
            ->when(
                $request->input('filter'),
                fn ($query) => $query->defaultFilter($request->input('filter'))
            )
            ->orderByRaw('COALESCE(legal_name, business_name) ASC')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
