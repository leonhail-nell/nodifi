<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\IntroducerOrganisationData;
use App\Crm\Deals\Http\Requests\GetIntroducerOrganisationsRequest;

final readonly class GetIntroducerOrganisationsController
{
    public function __invoke(GetIntroducerOrganisationsRequest $request)
    {
        return IntroducerOrganisationData::collection($request
            ->authenticatedUser()
            ->defaultGroupOrFail()
            ->organisations()
            ->whereNotNull('introducer_group_id')
            ->notArchived()
            ->defaultFilter($request->input('search'))
            ->orderByRaw('COALESCE(legal_name, business_name) ASC')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
