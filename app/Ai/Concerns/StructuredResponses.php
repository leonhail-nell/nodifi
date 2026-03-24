<?php

declare(strict_types=1);

namespace App\Ai\Concerns;

use Laravel\Ai\Responses\AgentResponse;
use Laravel\Ai\Responses\StructuredAgentResponse;

trait StructuredResponses
{
    public static function structuredResponse(AgentResponse $response): array
    {
        // The AI SDK won't type the response when it is structured, so we
        // have to duck-type it:
        if ($response instanceof StructuredAgentResponse) {
            return $response->structured;
        }

        return [];
    }
}
