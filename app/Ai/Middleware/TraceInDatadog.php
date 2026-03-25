<?php

declare(strict_types=1);

namespace App\Ai\Middleware;

use App\Integrations\Datadog\Data\Traces\SendLlmSpansRequestData;
use App\Integrations\Datadog\Datadog;
use App\Integrations\Datadog\Requests\Traces\SendLlmSpansRequest;
use Closure;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\AgentResponse;
use Throwable;

use function Illuminate\Support\defer;

class TraceInDatadog
{
    public function handle(AgentPrompt $prompt, Closure $next)
    {
        // Only trace laravel agent calls in monitored environments.
        if (! app()->environment('production', 'staging', 'review')) {
            return $next($prompt);
        }

        $start = now();

        try {
            $response = $next($prompt);

            $end = now();

            // We can only trace `AgentResponse`. If something else is
            // returned (which should not happen), we will continue
            // as normal.
            if (! $response instanceof AgentResponse) {
                return $response;
            }

            defer(fn () => app(Datadog::class)->send(SendLlmSpansRequest::make(
                SendLlmSpansRequestData::fromLaravelAgent(
                    prompt: $prompt,
                    response: $response,
                    start: $start,
                    end: $end,
                )
            )))->always();
        } catch (Throwable $exception) {
            $end = now();

            defer(fn () => app(Datadog::class)->send(SendLlmSpansRequest::make(
                SendLlmSpansRequestData::fromLaravelAgentError(
                    prompt: $prompt,
                    exception: $exception,
                    start: $start,
                    end: $end,
                )
            )))->always();

            throw $exception;
        }

        return $response;
    }
}
