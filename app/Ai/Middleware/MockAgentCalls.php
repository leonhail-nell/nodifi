<?php

declare(strict_types=1);

namespace App\Ai\Middleware;

use App\Ai\Contracts\MocksAgentCalls;
use Closure;
use Laravel\Ai\Prompts\AgentPrompt;

class MockAgentCalls
{
    public function handle(
        AgentPrompt $prompt,
        Closure $next,
    ) {
        $agent = $prompt->agent;

        $mocked = config('ai.mocked.'.$agent::class, false);

        if ($mocked && $agent instanceof MocksAgentCalls) {
            throw_if(
                $agent->mockResponses()->isEmpty(),
                'No mock responses available.'
            );

            return $agent->mockResponses()->random();
        }

        return $next($prompt);
    }
}
