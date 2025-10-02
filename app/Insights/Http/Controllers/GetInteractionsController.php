<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Data\Responses\InteractionData;
use App\Insights\Http\Requests\GetInteractionsRequest;
use Illuminate\Database\Eloquent\Builder;

final readonly class GetInteractionsController
{
    public function __invoke(GetInteractionsRequest $request)
    {
        return InteractionData::collection(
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
                )
        );
    }
}
