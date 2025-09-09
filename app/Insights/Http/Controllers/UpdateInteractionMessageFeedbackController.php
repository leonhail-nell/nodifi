<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Insights\Data\Responses\InteractionMessageFeedbackData;
use App\Insights\Http\Requests\CreateOrUpdateInteractionMessageFeedbackRequest;
use App\Models\Application\InsightsInteractionMessage;
use App\Models\Application\InsightsInteractionMessageFeedback;
use Illuminate\Http\Response;

class UpdateInteractionMessageFeedbackController extends Controller
{
    public function __invoke(
        CreateOrUpdateInteractionMessageFeedbackRequest $request,
        InsightsInteractionMessage $interactionMessage,
    ): InteractionMessageFeedbackData {
        $feedback = $interactionMessage->feedback;
        abort_unless(
            $feedback instanceof InsightsInteractionMessageFeedback,
            Response::HTTP_NOT_FOUND
        );

        $feedback->update([
            'rating' => $request->input('rating'),
            'comment' => $request->input('comment'),
        ]);

        return InteractionMessageFeedbackData::fromInteractionMessageFeedback($feedback);
    }
}
