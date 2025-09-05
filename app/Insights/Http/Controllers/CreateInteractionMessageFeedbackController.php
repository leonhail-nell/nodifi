<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Insights\Data\Responses\InteractionMessageFeedbackData;
use App\Insights\Http\Requests\CreateOrUpdateInteractionMessageFeedbackRequest;
use App\Models\Application\InsightsInteractionMessage;
use App\Models\Application\InsightsInteractionMessageFeedback;

class CreateInteractionMessageFeedbackController extends Controller
{
    public function __invoke(
        CreateOrUpdateInteractionMessageFeedbackRequest $request,
        InsightsInteractionMessage $interactionMessage,
    ): InteractionMessageFeedbackData {
        $feedback = InsightsInteractionMessageFeedback::create([
            'user_id' => $request->authenticatedUser()->id,
            'insights_interaction_message_id' => $interactionMessage->id,
            'rating' => $request->input('rating'),
            'comment' => $request->input('comment'),
        ]);

        return InteractionMessageFeedbackData::fromInteractionMessageFeedback($feedback);
    }
}
