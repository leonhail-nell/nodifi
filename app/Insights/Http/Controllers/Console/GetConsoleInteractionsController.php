<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers\Console;

use App\Insights\Data\Responses\Console\InteractionData;
use Illuminate\Http\Request;

final readonly class GetConsoleInteractionsController
{
    public function __invoke(Request $request)
    {
        return InteractionData::collection(
            $request->authenticatedUser()
                ->insightsInteractions()
                ->latest()
                ->get()
        );
    }
}
