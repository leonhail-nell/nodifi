<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\InsightsInteraction;
use Illuminate\Http\Response;

class DeleteInteractionController extends Controller
{
    public function __invoke(
        InsightsInteraction $interaction,
    ): Response {
        $interaction->delete();

        return response()->noContent();
    }
}
