<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\IndividualData;
use App\Crm\Deals\Http\Requests\SearchRequest;
use App\Models\Application\Application;
use App\Models\Crm\RelatedContact;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class SearchIndividualsController
{
    public function __invoke(
        SearchRequest $request,
        Application $application,
    ) {
        return IndividualData::collect($request
            ->authenticatedUser()
            ->defaultGroupOrFail()
            ->individuals()
            ->defaultFilter($request->input('search'))
            ->notIncluding(
                $application
                    ->relatedContacts
                    ->map(fn (RelatedContact $contact) => $contact->individual)
                    ->filter()
            )
            ->paginate(
                perPage: $request->rowsPerPage(),
                page: $request->page(),
            ),
            PaginatedDataCollection::class
        );
    }
}
