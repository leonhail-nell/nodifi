<?php

declare(strict_types=1);

namespace App\Ai\Middleware;

use App\Insights\Data\TraceInputs\LaravelAgentInputData;
use App\Insights\Data\TraceOutputs\FailedStepOutputData;
use App\Insights\Data\TraceOutputs\LaravelAgentOutputData;
use App\Insights\Enums\TraceStepType;
use App\Models\Evaluations\TraceRun;
use Closure;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\AgentResponse;
use Throwable;

class TraceInDatabase
{
    public function handle(
        AgentPrompt $prompt,
        Closure $next,
    ) {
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

            TraceRun::create([
                'step_type' => TraceStepType::LaravelAgent,
                'input_data' => LaravelAgentInputData::fromAgentPrompt($prompt),
                'output_data' => LaravelAgentOutputData::fromAgentResponse($response),
                'started_at' => $start->format('Y-m-d H:i:s.u'),
                'finished_at' => $end->format('Y-m-d H:i:s.u'),
            ]);
        } catch (Throwable $exception) {
            $end = now();

            TraceRun::create([
                'step_type' => TraceStepType::LaravelAgent,
                'input_data' => LaravelAgentInputData::fromAgentPrompt($prompt),
                'output_data' => FailedStepOutputData::fromException($exception),
                'started_at' => $start->format('Y-m-d H:i:s.u'),
                'finished_at' => $end->format('Y-m-d H:i:s.u'),
            ]);

            throw $exception;
        }

        return $response;
    }
}
