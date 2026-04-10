<?php

declare(strict_types=1);

namespace App\Ai\Middleware;

use App\Insights\Data\TraceInputs\LaravelAgentInputData;
use App\Insights\Data\TraceOutputs\FailedStepOutputData;
use App\Insights\Data\TraceOutputs\LaravelAgentOutputData;
use App\Insights\Enums\TraceStepType;
use App\Models\Evaluations\TraceRun;
use Carbon\CarbonInterface;
use Closure;
use Laravel\Ai\Files\Base64Document;
use Laravel\Ai\Files\Base64Image;
use Laravel\Ai\Files\LocalDocument;
use Laravel\Ai\Files\LocalImage;
use Laravel\Ai\Prompts\AgentPrompt;
use Laravel\Ai\Responses\AgentResponse;
use Laravel\Ai\Responses\StreamableAgentResponse;
use Laravel\Ai\Responses\StreamedAgentResponse;
use Throwable;

use function Illuminate\Support\defer;

class TraceInDatabase
{
    public function handle(
        AgentPrompt $prompt,
        Closure $next,
    ) {
        $start = now();

        try {
            $response = $next($prompt);

            return match (true) {
                $response instanceof StreamableAgentResponse => $response->then(fn (StreamedAgentResponse $streamedResponse) => $this->traceResponse($prompt, $streamedResponse, $start, end: now())),
                $response instanceof AgentResponse => $this->traceResponse($prompt, $response, $start, end: now()),
                default => $response,
            };
        } catch (Throwable $exception) {
            $end = now();

            defer(function () use ($prompt, $exception, $start, $end) {
                $trace = TraceRun::create([
                    'step_type' => TraceStepType::LaravelAgent,
                    'input_data' => LaravelAgentInputData::fromAgentPrompt($prompt),
                    'output_data' => FailedStepOutputData::fromException($exception),
                    'started_at' => $start->format('Y-m-d H:i:s.u'),
                    'finished_at' => $end->format('Y-m-d H:i:s.u'),
                ]);

                $this->storeAttachments($trace, $prompt);
            })->always();

            throw $exception;
        }
    }

    private function traceResponse(
        AgentPrompt $prompt,
        AgentResponse $response,
        CarbonInterface $start,
        CarbonInterface $end,
    ): AgentResponse {
        defer(function () use ($prompt, $response, $start, $end) {
            $trace = TraceRun::create([
                'step_type' => TraceStepType::LaravelAgent,
                'input_data' => LaravelAgentInputData::fromAgentPrompt($prompt),
                'output_data' => LaravelAgentOutputData::fromAgentResponse($response),
                'started_at' => $start->format('Y-m-d H:i:s.u'),
                'finished_at' => $end->format('Y-m-d H:i:s.u'),
            ]);

            $this->storeAttachments($trace, $prompt);
        })->always();

        return $response;
    }

    private function storeAttachments(
        TraceRun $trace,
        AgentPrompt $prompt,
    ): void {
        $prompt->attachments->each(fn ($attachment) => match (true) {
            $attachment instanceof Base64Document,
            $attachment instanceof Base64Image,
            $attachment instanceof LocalDocument,
            $attachment instanceof LocalImage => $trace->storeContent(
                name: $attachment->name() ?: 'Unknown',
                content: $attachment->content(),
            ),
            default => null,
        });
    }
}
