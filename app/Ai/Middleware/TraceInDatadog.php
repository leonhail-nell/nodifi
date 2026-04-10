<?php

declare(strict_types=1);

namespace App\Ai\Middleware;

use App\Integrations\Datadog\Data\Traces\SendLlmSpansRequestData;
use App\Integrations\Datadog\Datadog;
use App\Integrations\Datadog\Requests\Traces\SendLlmSpansRequest;
use Carbon\CarbonInterface;
use Closure;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\AgentResponse;
use Laravel\Ai\Responses\StreamableAgentResponse;
use Laravel\Ai\Responses\StreamedAgentResponse;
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

            return match (true) {
                $response instanceof StreamableAgentResponse => $response->then(fn (StreamedAgentResponse $streamedResponse) => $this->traceResponse($prompt, $streamedResponse, $start, end: now())),
                $response instanceof AgentResponse => $this->traceResponse($prompt, $response, $start, end: now()),
                default => $response
            };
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
    }

    private function traceResponse(
        AgentPrompt $prompt,
        AgentResponse $response,
        CarbonInterface $start,
        CarbonInterface $end,
    ): AgentResponse {
        defer(fn () => app(Datadog::class)->send(SendLlmSpansRequest::make(
            SendLlmSpansRequestData::fromLaravelAgent(
                prompt: $prompt,
                response: $response,
                start: $start,
                end: $end,
            )
        )))->always();

        return $response;
    }
}
