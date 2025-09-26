<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Data\Responses\InteractionData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

final readonly class GetInteractionsController
{
    public function __invoke(Request $request): Collection
    {
        $interactions = $request->authenticatedUser()
            ->insightsInteractions()
            ->with(['messages'])
            ->when(filled($request->input('filter')),
                fn (Builder $query) => $query->whereLike('title', '%'.$request->input('filter').'%')
            )
            ->orderByDesc('pinned')
            ->latest()
            ->get();

        return $interactions->map(fn ($interaction) => InteractionData::fromInteraction($interaction));
    }
}
