<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\IndividualData;
use App\Crm\Deals\Http\Requests\SearchRequest;
use App\Models\Application\Application;
use RuntimeException;

final readonly class SearchIndividualsController
{
    public function __invoke(
        SearchRequest $request,
        Application $application,
    ) {
        throw_if(
            is_null($request->authenticatedUser()->defaultGroup),
            new RuntimeException()
        );

        return IndividualData::collection($request
            ->authenticatedUser()
            ->defaultGroup
            ->individuals()
            ->notArchived()
            ->when(
                $request->has('search'),
                fn ($query) => $query->where(fn ($query) => $query
                    ->orWhereRaw('LOWER(first_name) LIKE ?', '%'.strtolower($request->input('search', '')).'%')
                    ->orWhereRaw('LOWER(last_name) LIKE ?', '%'.strtolower($request->input('search', '')).'%')
                    ->orWhereLike('phone', '%'.$request->input('search', '').'%')
                    ->orWhereRaw('LOWER(email) LIKE ?', '%'.strtolower($request->input('search', '')).'%')
                    ->orWhereRaw('LOWER(introducer_primary_email) LIKE ?', '%'.strtolower($request->input('search', '')).'%')
                    ->orWhereRaw('LOWER(introducer_secondary_email) LIKE ?', '%'.strtolower($request->input('search', '')).'%')
                )
            )
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            )
        );
    }
}
