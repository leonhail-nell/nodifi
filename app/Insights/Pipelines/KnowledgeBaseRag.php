<?php

declare(strict_types=1);

namespace App\Insights\Pipelines;

use App\Insights\Data\TraceInputs\UserQueryInputData;
use App\Insights\Enums\TraceStepType;
use App\Insights\Pipelines\Actions\ActionTracer;
use App\Insights\Pipelines\Actions\ConverseWithBedrockAction;
use App\Insights\Pipelines\Actions\DecomposeQueryAction;
use App\Insights\Pipelines\Actions\RetrieveQueriesAction;
use App\Models\Evaluations\TraceRun;
use Illuminate\Support\Facades\Pipeline;

final readonly class KnowledgeBaseRag
{
    public function __construct(
        private DecomposeQueryAction $decomposeQueryAction,
        private RetrieveQueriesAction $retrieveQueriesAction,
        private ConverseWithBedrockAction $converseWithBedrockAction,
    ) {}

    public function __invoke(KnowledgeBaseRagContext $context): KnowledgeBaseRagContext
    {
        TraceRun::create([
            'evaluation_run_id' => $context->evaluationRunId,
            'turn_id' => $context->turnId,
            'interaction_message_id' => $context->interactionMessageId,
            'step_type' => TraceStepType::UserQuery,
            'input_data' => UserQueryInputData::fromKnowledgeBaseRagContext($context),
            'output_data' => null,
            'started_at' => now()->format('Y-m-d H:i:s.u'),
            'finished_at' => now()->format('Y-m-d H:i:s.u'),
        ]);

        return Pipeline::send($context)
            ->through([
                new ActionTracer($this->decomposeQueryAction),
                new ActionTracer($this->retrieveQueriesAction),
                new ActionTracer($this->converseWithBedrockAction),
            ])
            ->thenReturn();
    }
}
