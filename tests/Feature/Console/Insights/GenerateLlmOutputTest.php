<?php

declare(strict_types=1);

use App\Insights\Enums\Evaluator;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Models\Evaluations\Dataset;
use App\Models\Evaluations\EvaluationRun;
use App\Models\Evaluations\Example;
use App\Models\Evaluations\Turn;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\MockHandler;
use Aws\Result;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

/**
 * Create a retrieval result for mock responses
 */
function createLlmOutputRetrievalResult(): Result
{
    return new Result([
        'retrievalResults' => [
            [
                'content' => ['text' => 'Sample lender policy information'],
                'score' => 0.95,
                'metadata' => [],
            ],
        ],
    ]);
}

/**
 * Create a decomposition result for mock responses
 */
function createLlmOutputDecompositionResult(): Result
{
    return new Result([
        'output' => [
            'message' => [
                'content' => [
                    ['text' => '<generated_queries><query>What are the requirements?</query></generated_queries><standalone_question>What are the requirements?</standalone_question>'],
                ],
            ],
        ],
        'usage' => [
            'inputTokens' => 50,
            'outputTokens' => 30,
        ],
    ]);
}

/**
 * Create a generation result for mock responses
 */
function createLlmOutputGenerationResult(string $response = 'Generated response from LLM'): Result
{
    return new Result([
        'output' => [
            'message' => [
                'content' => [
                    ['text' => "<scratchpad>Analysis here</scratchpad><response>{$response}</response>"],
                ],
            ],
        ],
        'usage' => [
            'inputTokens' => 100,
            'outputTokens' => 50,
        ],
    ]);
}

/**
 * Setup AWS clients with mock handlers for a given number of turns
 */
function setupMockClientsForTurns(int $turns): void
{
    $runtimeResults = [];
    $agentRuntimeResults = [];

    for ($i = 0; $i < $turns; $i++) {
        // Each turn needs: 1 retrieval, 1 decomposition, 1 generation
        $agentRuntimeResults[] = createLlmOutputRetrievalResult();
        $runtimeResults[] = createLlmOutputDecompositionResult();
        $runtimeResults[] = createLlmOutputGenerationResult();
    }

    // Create Bedrock Runtime Client (for converse calls)
    $runtimeMockHandler = new MockHandler($runtimeResults);
    $bedrockRuntimeClient = new BedrockRuntimeClient([
        'version' => 'latest',
        'region' => 'us-east-1',
        'handler' => $runtimeMockHandler,
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
    ]);
    app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);

    // Create Bedrock Agent Runtime Client (for retrieval calls)
    $agentRuntimeMockHandler = new MockHandler($agentRuntimeResults);
    $bedrockAgentRuntimeClient = new BedrockAgentRuntimeClient([
        'version' => 'latest',
        'region' => 'us-east-1',
        'handler' => $agentRuntimeMockHandler,
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
    ]);
    app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);
}

it('processes a dataset with single-turn examples successfully', function () {
    setupMockClientsForTurns(1);

    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();
    Turn::factory()->create([
        'example_id' => $example->id,
        'turn_number' => 1,
        'query' => 'What are the lender requirements?',
        'expected_answer' => 'The lender requires X, Y, and Z.',
    ]);

    $dataset->examples()->attach($example);

    $this
        ->artisan('insights:generate-llm-output', ['dataset-id' => $dataset->id])
        ->assertSuccessful();

    expect(EvaluationRun::count())->toBe(1);

    $evaluationRun = EvaluationRun::first();
    expect($evaluationRun->dataset_id)->toBe($dataset->id);
    expect($evaluationRun->evaluators)->toContain(Evaluator::CountCorrectLenders);
    expect($evaluationRun->config)->toHaveKey('knowledge_base');
    expect($evaluationRun->config)->toHaveKey('llm_model');
    expect($evaluationRun->inference_started_at)->not()->toBeNull();
    expect($evaluationRun->inference_finished_at)->not()->toBeNull();

    // Should have 4 trace runs per turn: UserQuery, QueryDecomposition, Retrieval, LlmGeneration
    expect($evaluationRun->traceRuns()->count())->toBe(4);
});

it('processes a dataset with multi-turn conversations', function () {
    setupMockClientsForTurns(3);

    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();

    Turn::factory()->create([
        'example_id' => $example->id,
        'turn_number' => 1,
        'query' => 'First question',
    ]);

    Turn::factory()->create([
        'example_id' => $example->id,
        'turn_number' => 2,
        'query' => 'Follow-up question',
    ]);

    Turn::factory()->create([
        'example_id' => $example->id,
        'turn_number' => 3,
        'query' => 'Final question',
    ]);

    $dataset->examples()->attach($example);

    $this
        ->artisan('insights:generate-llm-output', ['dataset-id' => $dataset->id])
        ->assertSuccessful();

    $evaluationRun = EvaluationRun::first();
    // 3 turns × 4 trace runs per turn = 12 total trace runs
    expect($evaluationRun->traceRuns()->count())->toBe(12);
});

it('displays correct configuration in output', function () {
    setupMockClientsForTurns(1);

    $dataset = Dataset::factory()->create(['name' => 'Test Dataset']);
    $example = Example::factory()->create();
    Turn::factory()->create(['example_id' => $example->id]);

    $dataset->examples()->attach($example);

    $this
        ->artisan('insights:generate-llm-output', ['dataset-id' => $dataset->id])
        ->expectsOutputToContain('Processing dataset: Test Dataset')
        ->expectsOutputToContain('Total examples: 1')
        ->expectsOutputToContain('Configuration:')
        ->expectsOutputToContain('Knowledge Base:')
        ->expectsOutputToContain('LLM Model:')
        ->expectsOutputToContain('Temperature:')
        ->expectsOutputToContain('Retrieval Results:')
        ->assertSuccessful();
});

it('fails when dataset does not exist', function () {
    $this
        ->artisan('insights:generate-llm-output', ['dataset-id' => '999999'])
        ->assertFailed();
})->throws(ModelNotFoundException::class);

it('fails when dataset has no examples', function () {
    $dataset = Dataset::factory()->create();

    $this
        ->artisan('insights:generate-llm-output', ['dataset-id' => $dataset->id])
        ->expectsOutputToContain('Dataset has no examples')
        ->assertFailed();

    expect(EvaluationRun::count())->toBe(0);
});

it('stops processing example when turn fails', function () {
    // Setup mocks for first turn (success) and second turn (failure on decomposition)
    $runtimeResults = [
        createLlmOutputDecompositionResult(), // Turn 1 decomposition - success
        createLlmOutputGenerationResult('First response'), // Turn 1 generation - success
        new Exception('Simulated failure on turn 2'), // Turn 2 decomposition - failure
    ];

    $agentRuntimeResults = [
        createLlmOutputRetrievalResult(), // Turn 1 retrieval - success
        createLlmOutputRetrievalResult(), // Turn 2 retrieval - will succeed before failure
    ];

    $runtimeMockHandler = new MockHandler($runtimeResults);
    $bedrockRuntimeClient = new BedrockRuntimeClient([
        'version' => 'latest',
        'region' => 'us-east-1',
        'handler' => $runtimeMockHandler,
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
    ]);
    app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);

    $agentRuntimeMockHandler = new MockHandler($agentRuntimeResults);
    $bedrockAgentRuntimeClient = new BedrockAgentRuntimeClient([
        'version' => 'latest',
        'region' => 'us-east-1',
        'handler' => $agentRuntimeMockHandler,
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
    ]);
    app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();

    Turn::factory()->create([
        'example_id' => $example->id,
        'turn_number' => 1,
        'query' => 'First question',
    ]);

    $turn2 = Turn::factory()->create([
        'example_id' => $example->id,
        'turn_number' => 2,
        'query' => 'Second question',
    ]);

    Turn::factory()->create([
        'example_id' => $example->id,
        'turn_number' => 3,
        'query' => 'Third question',
    ]);

    $dataset->examples()->attach($example);

    $this
        ->artisan('insights:generate-llm-output', ['dataset-id' => $dataset->id])
        ->expectsOutputToContain('✓ Turn')
        ->expectsOutputToContain("✗ Turn {$turn2->id} failed: Simulated failure on turn 2")
        ->assertSuccessful();
});

it('handles missing application type in example config', function () {
    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create([
        'config' => [],
    ]);
    $turn = Turn::factory()->create(['example_id' => $example->id]);

    $dataset->examples()->attach($example);

    $this
        ->artisan('insights:generate-llm-output', ['dataset-id' => $dataset->id])
        ->expectsOutputToContain("✗ Turn {$turn->id} failed: Example missing application type in config");
});

it('creates evaluation run with correct configuration', function () {
    setupMockClientsForTurns(1);

    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();
    Turn::factory()->create(['example_id' => $example->id]);

    $dataset->examples()->attach($example);

    $this
        ->artisan('insights:generate-llm-output', ['dataset-id' => $dataset->id])
        ->assertSuccessful();

    expect(EvaluationRun::count())->toBe(1);

    $evaluationRun = EvaluationRun::first();
    expect($evaluationRun->dataset_id)->toBe($dataset->id);
    expect($evaluationRun->evaluators)->toContain(Evaluator::CountCorrectLenders);
    expect($evaluationRun->config)->toHaveKeys([
        'knowledge_base',
        'llm_model',
        'temperature',
        'number_of_retrieval_results',
    ]);
    expect($evaluationRun->config['knowledge_base'])->toBe(KnowledgeBase::LenderFacets->value);
    expect($evaluationRun->config['llm_model'])->toBe(LlmModel::ClaudeSonnet4->value);
    expect($evaluationRun->config['temperature'])->toBe(0.2);
    expect($evaluationRun->config['number_of_retrieval_results'])->toBe(20);
    expect($evaluationRun->inference_started_at)->not()->toBeNull();
    expect($evaluationRun->inference_finished_at)->not()->toBeNull();
    expect($evaluationRun->started_at)->not()->toBeNull();
});

it('processes multiple examples in sequence', function () {
    setupMockClientsForTurns(3); // 3 examples × 1 turn each = 3 turns

    $dataset = Dataset::factory()->create();

    $example1 = Example::factory()->create();
    Turn::factory()->create(['example_id' => $example1->id]);

    $example2 = Example::factory()->create();
    Turn::factory()->create(['example_id' => $example2->id]);

    $example3 = Example::factory()->create();
    Turn::factory()->create(['example_id' => $example3->id]);

    $dataset->examples()->attach([$example1->id, $example2->id, $example3->id]);

    $this
        ->artisan('insights:generate-llm-output', ['dataset-id' => $dataset->id])
        ->expectsOutputToContain('Processing example 1/3')
        ->expectsOutputToContain('Processing example 2/3')
        ->expectsOutputToContain('Processing example 3/3')
        ->assertSuccessful();

    $evaluationRun = EvaluationRun::first();
    // 3 examples × 1 turn × 4 trace runs = 12 total trace runs
    expect($evaluationRun->traceRuns()->count())->toBe(12);
});

it('handles mixed single and multi-turn examples', function () {
    setupMockClientsForTurns(4); // 1 single-turn + 3 multi-turn = 4 turns total

    $dataset = Dataset::factory()->create();

    $singleTurnExample = Example::factory()->create();
    Turn::factory()->create(['example_id' => $singleTurnExample->id]);

    $multiTurnExample = Example::factory()->create();
    Turn::factory()->create(['example_id' => $multiTurnExample->id, 'turn_number' => 1]);
    Turn::factory()->create(['example_id' => $multiTurnExample->id, 'turn_number' => 2]);
    Turn::factory()->create(['example_id' => $multiTurnExample->id, 'turn_number' => 3]);

    $dataset->examples()->attach([$singleTurnExample->id, $multiTurnExample->id]);

    $this
        ->artisan('insights:generate-llm-output', ['dataset-id' => $dataset->id])
        ->expectsOutputToContain('single-turn')
        ->expectsOutputToContain('3-turn conversation')
        ->assertSuccessful();

    $evaluationRun = EvaluationRun::first();
    // (1 turn × 4 traces) + (3 turns × 4 traces) = 16 total trace runs
    expect($evaluationRun->traceRuns()->count())->toBe(16);
});
