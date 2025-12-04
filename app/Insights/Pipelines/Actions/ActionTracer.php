<?php

declare(strict_types=1);

namespace App\Insights\Pipelines\Actions;

use App\Insights\Contracts\TraceableAction;
use App\Insights\Enums\TraceStepType;
use App\Insights\Pipelines\KnowledgeBaseRagContext;
use App\Models\Evaluations\TraceRun;
use Carbon\CarbonImmutable;
use Closure;

final readonly class ActionTracer
{
    public function __construct(
        private TraceableAction $action,
    ) {}

    public function __invoke(KnowledgeBaseRagContext $context, Closure $next): KnowledgeBaseRagContext
    {
        $startTime = now()->toImmutable();

        $result = $this->action->__invoke($context, $next);

        $finishTime = now()->toImmutable();

        TraceRun::create([
            'interaction_message_id' => $context->interactionMessageId,
            'step_type' => $this->action->traceStepType()->value,
            'input_data' => $this->action->traceInputData($context),
            'output_data' => $this->action->traceOutputData($result),
            'started_at' => $startTime->format('Y-m-d H:i:s.u'),
            // If the action is streaming LLM generation setting finished_at is handled after the stream has been consumed
            'finished_at' => $this->getFinishedAt($context->stream, $finishTime)?->format('Y-m-d H:i:s.u'),
        ]);

        return $result;
    }

    private function getFinishedAt(bool $stream, CarbonImmutable $finishTime): ?CarbonImmutable
    {
        return $stream && $this->action->traceStepType() === TraceStepType::LlmGeneration ? null : $finishTime;
    }
}
