<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\OrganisationData;
use App\Crm\Deals\Http\Requests\SearchRequest;
use App\Models\Application\Application;

final readonly class SearchOrganisationsController
{
    public function __invoke(
        SearchRequest $request,
        Application $application,
    ) {
        return OrganisationData::collection($request
            ->authenticatedUser()
            ->defaultGroupOrFail()
            ->organisations()
            ->defaultFilter($request->input('search'))
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
