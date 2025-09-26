<?php

declare(strict_types=1);

namespace App\Insights\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Insights\Data\Responses\InteractionData;
use App\Insights\Http\Requests\UpdateInteractionRequest;
use App\Models\Application\InsightsInteraction;

class UpdateInteractionController extends Controller
{
    public function __invoke(
        UpdateInteractionRequest $request,
        InsightsInteraction $interaction,
    ): InteractionData {
        if ($request->has('title')) {
            $interaction->title = is_string($request->input('title')) ? substr($request->input('title'), 0, 450) : null;
        }

        if ($request->has('pinned')) {
            $interaction->pinned = $request->boolean('pinned');
        }

        $interaction->save();

        return InteractionData::fromInteraction($interaction);
    }
}
