<?php

declare(strict_types=1);

namespace App\Quotes\Http\Controllers;

use App\Models\Application\QuoteSetting;
use App\Quotes\Actions\ListStandaloneQuotes;
use App\Quotes\Data\StandaloneQuoteIndexData;
use App\Quotes\Requests\StandaloneQuoteRequest;
use Illuminate\Support\Facades\Gate;
use Spatie\LaravelData\PaginatedDataCollection;

class GetStandaloneQuotesController
{
    public function __invoke(
        StandaloneQuoteRequest $request,
        ListStandaloneQuotes $listStandaloneQuotes,
    ) {
        Gate::forUser($user = $request->authenticatedUser())
            ->authorize('viewAny', QuoteSetting::class);

        return StandaloneQuoteIndexData::collect($listStandaloneQuotes(
            user: $user,
            filter: $request->input('filter'),
            page: $request->page(),
            rowsPerPage: $request->rowsPerPage(),
        ), PaginatedDataCollection::class);
    }
}
