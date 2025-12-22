<?php

declare(strict_types=1);

use App\Insights\Data\TraceInputs\ConverseWithBedrockInputData;
use App\Insights\Data\TraceInputs\DecomposeQueryInputData;
use App\Insights\Data\TraceInputs\RetrieveQueriesInputData;
use App\Insights\Data\TraceOutputs\ConverseWithBedrockOutputData;
use App\Insights\Data\TraceOutputs\DecomposeQueryOutputData;
use App\Insights\Data\TraceOutputs\RetrieveQueriesOutputData;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Enums\TraceStepType;
use App\Models\Application\InsightsInteraction;
use App\Models\Evaluations\TraceRun;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe('trace run input / output casting', function () {
    it('stores and retrieves correct polymorphic types', function ($stepType, $inputClass, $outputClass, $inputData, $outputData) {
        $interaction = InsightsInteraction::factory()->withUser()->create();

        $traceRun = TraceRun::create([
            'interaction_id' => $interaction->id,
            'step_type' => $stepType,
            'input_data' => $inputClass::from($inputData),
            'output_data' => $outputClass::from($outputData),
            'started_at' => now()->format('Y-m-d H:i:s.u'),
            'finished_at' => now()->format('Y-m-d H:i:s.u'),
        ]);

        $retrieved = TraceRun::find($traceRun->id);

        expect($retrieved->input_data)->toBeInstanceOf($inputClass);
        expect($retrieved->output_data)->toBeInstanceOf($outputClass);
    })
        ->with([
            'Query Decomposition' => [
                'stepType' => TraceStepType::QueryDecomposition,
                'inputClass' => DecomposeQueryInputData::class,
                'outputClass' => DecomposeQueryOutputData::class,
                'inputData' => [
                    'userQuery' => 'What is the interest rate?',
                    'conversationHistory' => null,
                ],
                'outputData' => [
                    'decomposedQueries' => ['query1', 'query2'],
                    'inputTokens' => 100,
                    'outputTokens' => 50,
                ],
            ],
            'Retrieval' => [
                'stepType' => TraceStepType::Retrieval,
                'inputClass' => RetrieveQueriesInputData::class,
                'outputClass' => RetrieveQueriesOutputData::class,
                'inputData' => [
                    'decomposedQueries' => ['query1', 'query2'],
                    'knowledgeBase' => KnowledgeBase::LenderFacets,
                    'applicationType' => ApplicationType::ConsumerAsset,
                    'numberOfResults' => 20,
                ],
                'outputData' => [
                    'retrievalResults' => null,
                ],
            ],
            'LLM Generation' => [
                'stepType' => TraceStepType::LlmGeneration,
                'inputClass' => ConverseWithBedrockInputData::class,
                'outputClass' => ConverseWithBedrockOutputData::class,
                'inputData' => [
                    'userQuery' => 'What is the interest rate?',
                    'conversationHistory' => null,
                    'retrievalResults' => null,
                    'llmModel' => LlmModel::ClaudeSonnet4,
                    'temperature' => 0.2,
                    'stream' => false,
                    'systemPrompt' => null,
                    'taskPrompt' => null,
                ],
                'outputData' => [
                    'content' => 'The interest rate is 5%',
                    'scratchpadContent' => null,
                    'inputTokens' => 150,
                    'outputTokens' => 75,
                    'llmInput' => 'Full prompt sent to LLM',
                ],
            ],
        ]);

    it('handles nullable properties correctly', function () {
        $interaction = InsightsInteraction::factory()->withUser()->create();

        $traceRun = TraceRun::create([
            'interaction_id' => $interaction->id,
            'step_type' => TraceStepType::QueryDecomposition,
            'input_data' => new DecomposeQueryInputData(
                userQuery: null,
                conversationHistory: null,
            ),
            'output_data' => new DecomposeQueryOutputData(
                decomposedQueries: null,
            ),
            'started_at' => now()->format('Y-m-d H:i:s.u'),
            'finished_at' => now()->format('Y-m-d H:i:s.u'),
        ]);

        $retrieved = TraceRun::find($traceRun->id);

        expect($retrieved->input_data)->toBeInstanceOf(DecomposeQueryInputData::class);
        expect($retrieved->asDecomposeQueryInput()->userQuery)->toBeNull();
        expect($retrieved->asDecomposeQueryInput()->conversationHistory)->toBeNull();
        expect($retrieved->asDecomposeQueryOutput()->decomposedQueries)->toBeNull();
    });
});
