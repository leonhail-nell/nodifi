<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Data\Responses\InteractionData;
use App\Insights\Http\Requests\GetInteractionsRequest;
use Illuminate\Database\Eloquent\Builder;
use Spatie\LaravelData\PaginatedDataCollection;

final readonly class GetInteractionsController
{
    public function __invoke(GetInteractionsRequest $request)
    {
        return InteractionData::collect(
            $request->authenticatedUser()
                ->insightsInteractions()
                ->when(filled($request->string('filter')),
                    fn (Builder $query) => $query->whereLike('title', '%'.$request->string('filter').'%')
                )
                ->orderByDesc('pinned')
                ->latest()
                ->paginate(
                    perPage: $request->rowsPerPage(),
                    page: $request->page()
                ),
            PaginatedDataCollection::class
        );
    }
}
