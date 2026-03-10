<?php

declare(strict_types=1);

namespace App\Crm\Individuals\Http\Controllers;

use App\Crm\Individuals\Http\Requests\GetIntroducerApplicableOrganisationsRequest;
use App\Data\ApplicableEntityData;
use App\Enums\Platform;
use App\Models\Crm\Individual;
use Spatie\LaravelData\PaginatedDataCollection;

class GetIntroducerApplicableOrganisationsController
{
    public function __invoke(
        GetIntroducerApplicableOrganisationsRequest $request,
        Individual $individual,
    ) {
        // Get IDs of organisations already attached to the individual
        // via introducer group.
        $attachedOrganisationIds = $individual
            ->introducer_organisations
            ->pluck('id');

        return ApplicableEntityData::collect($request
            ->authenticatedUser()
            ->defaultGroupOrFail()
            ->organisations()
            ->notArchived()
            ->whereNotIn('id', $attachedOrganisationIds)
            ->whereHas(
                'introducerGroup',
                fn ($query) => $query
                    ->where('platform', Platform::IntroducerPortal)
                    ->where('active', true)
            )
            ->when(
                $request->input('filter'),
                fn ($query) => $query->defaultFilter($request->input('filter'))
            )
            ->orderByRaw('COALESCE(legal_name, business_name) ASC')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            ),
            PaginatedDataCollection::class
        );
    }
}
