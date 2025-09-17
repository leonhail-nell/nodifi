<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Application\InsightsInteractionMessage;
use Illuminate\Http\Response;

class DeleteInteractionMessageFeedbackController extends Controller
{
    public function __invoke(
        InsightsInteractionMessage $interactionMessage,
    ): Response {
        $interactionMessage->feedback?->delete();

        return response()->noContent();
    }
}
