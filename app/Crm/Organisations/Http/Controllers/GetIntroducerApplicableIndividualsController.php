<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Http\Requests\GetIntroducerApplicableIndividualsRequest;
use App\Data\ApplicableEntityData;
use App\Models\Crm\Organisation;
use Illuminate\Http\Response;
use Spatie\LaravelData\PaginatedDataCollection;

class GetIntroducerApplicableIndividualsController
{
    public function __invoke(
        Organisation $organisation,
        GetIntroducerApplicableIndividualsRequest $request,
    ) {
        $introducerGroup = $organisation
            ->load('introducerGroup.users.individuals')
            ->introducerGroup;

        abort_if(
            is_null($introducerGroup),
            Response::HTTP_NOT_FOUND,
        );

        // Get IDs of individuals already attached to the organisation
        // via introducer group.
        $attachedIndividualIds = $introducerGroup
            ->introducerIndividualsForBrokerGroup($organisation->owningBrokerGroup)
            ->pluck('id');

        return ApplicableEntityData::collect($organisation
            ->owningBrokerGroup
            ->individuals()
            ->whereNotIn('id', $attachedIndividualIds)
            ->defaultFilter($request->input('filter'))
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            ),
            PaginatedDataCollection::class
        );
    }
}
