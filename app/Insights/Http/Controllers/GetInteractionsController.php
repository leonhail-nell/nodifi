<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Insights\Data\Responses\InteractionData;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

final readonly class GetInteractionsController
{
    public function __invoke(Request $request): Collection
    {
        $interactions = $request->authenticatedUser()
            ->insightsInteractions()
            ->with(['messages'])
            ->orderByDesc('created_at')
            ->get();

        return $interactions->map(fn ($interaction) => InteractionData::fromInteraction($interaction));
    }
}
