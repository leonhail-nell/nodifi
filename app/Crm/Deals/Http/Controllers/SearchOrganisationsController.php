<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\OrganisationData;
use App\Crm\Deals\Http\Requests\SearchRequest;
use App\Models\Application\Application;
use App\Models\Crm\RelatedContact;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class SearchOrganisationsController
{
    public function __invoke(
        SearchRequest $request,
        Application $application,
    ) {
        return OrganisationData::collect($request
            ->authenticatedUser()
            ->defaultGroupOrFail()
            ->organisations()
            ->defaultFilter($request->input('search'))
            ->notIncluding(
                $application
                    ->relatedContacts
                    ->map(fn (RelatedContact $contact) => $contact->organisation)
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
