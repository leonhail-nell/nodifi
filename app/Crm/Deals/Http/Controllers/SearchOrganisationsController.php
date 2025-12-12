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
            ->notArchived()
            ->when(
                $request->has('search'),
                fn ($query) => $query->where(fn ($query) => $query
                    ->whereRaw('LOWER(legal_name) LIKE ?', ['%'.strtolower($request->input('search') ?: '').'%'])
                    ->orWhere(fn ($query) => $query
                        ->whereNull('legal_name')
                        ->whereRaw('LOWER(business_name) LIKE ?', ['%'.strtolower($request->input('search') ?: '').'%'])
                    )
                )
            )
            ->orderByRaw('COALESCE(legal_name, business_name) ASC')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
