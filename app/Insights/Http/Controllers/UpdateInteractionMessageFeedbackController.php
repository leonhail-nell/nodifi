<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Insights\Data\Responses\InteractionMessageFeedbackData;
use App\Insights\Http\Requests\UpdateInteractionMessageFeedbackRequest;
use App\Models\Application\InsightsInteractionMessage;
use App\Models\Application\InsightsInteractionMessageFeedback;
use Illuminate\Http\Response;

class UpdateInteractionMessageFeedbackController extends Controller
{
    public function __invoke(
        UpdateInteractionMessageFeedbackRequest $request,
        InsightsInteractionMessage $interactionMessage,
    ): InteractionMessageFeedbackData {
        $feedback = $interactionMessage->feedback;

        abort_unless(
            $feedback instanceof InsightsInteractionMessageFeedback,
            Response::HTTP_NOT_FOUND
        );

        if ($request->has('rating')) {
            $feedback->rating = $request->input('rating');
        }

        if ($request->has('comment')) {
            $feedback->comment = $request->input('comment');
        }

        $feedback->save();

        return InteractionMessageFeedbackData::fromInteractionMessageFeedback($feedback);
    }
}
