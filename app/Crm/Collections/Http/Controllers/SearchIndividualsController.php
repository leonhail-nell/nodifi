<?php

declare(strict_types=1);

namespace App\Crm\Collections\Http\Controllers;

use App\Crm\Collections\Data\Responses\IndividualData;
use App\Crm\Collections\Http\Requests\SearchIndividualsRequest;
use App\Models\Crm\Collection;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class SearchIndividualsController
{
    public function __invoke(
        SearchIndividualsRequest $request,
        Collection $collection,
    ) {
        return IndividualData::collect($request
            ->authenticatedUser()
            ->defaultGroupOrFail()
            ->individuals()
            ->whereNotIn('id', $collection->individualMembers->pluck('id'))
            ->defaultFilter($request->input('filter'))
            ->paginate(
                perPage: $request->rowsPerPage(defaultRowsPerPage: 50),
                page: $request->page(),
            ),
            PaginatedDataCollection::class
        );
    }
}
