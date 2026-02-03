<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Organisations\Data\Responses\ApplicableEntityData;
use App\Crm\Organisations\Http\Requests\GetIntroducerApplicableIndividualsRequest;
use App\Models\Crm\Organisation;
use Illuminate\Http\Response;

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
            ->users
            ->flatMap(fn ($user) => $user->individuals)
            ->filter(fn ($individual) => $individual->owning_broker_group_id === $organisation->owning_broker_group_id)
            ->pluck('id');

        return ApplicableEntityData::collection($organisation
            ->owningBrokerGroup
            ->individuals()
            ->whereNotIn('id', $attachedIndividualIds)
            ->defaultFilter($request->input('filter'))
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
