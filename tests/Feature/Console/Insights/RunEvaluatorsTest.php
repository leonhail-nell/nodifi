<?php

declare(strict_types=1);

use App\Insights\Data\TraceOutputs\ConverseWithBedrockOutputData;
use App\Insights\Enums\EvaluationRunStatus;
use App\Insights\Enums\Evaluator;
use App\Insights\Enums\TraceStepType;
use App\Models\Evaluations\Dataset;
use App\Models\Evaluations\EvaluationRun;
use App\Models\Evaluations\EvaluatorResult;
use App\Models\Evaluations\Example;
use App\Models\Evaluations\TraceRun;
use App\Models\Evaluations\Turn;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\MockHandler;
use Aws\Result;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

/**
 * Create an evaluator LLM response with a score
 */
function createEvaluatorResult(int $score = 5): Result
{
    return new Result([
        'output' => [
            'message' => [
                'content' => [
                    ['text' => "<scratchpad>Analysis</scratchpad><evaluation><score>{$score}</score></evaluation>"],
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
 * Setup mock BedrockRuntimeClient for evaluator calls
 */
function setupMockEvaluatorClient(int $numberOfCalls): void
{
    $results = [];

    for ($i = 0; $i < $numberOfCalls; $i++) {
        $results[] = createEvaluatorResult($i + 1);
    }

    $mockHandler = new MockHandler($results);
    $bedrockRuntimeClient = new BedrockRuntimeClient([
        'version' => 'latest',
        'region' => 'us-east-1',
        'handler' => $mockHandler,
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
    ]);
    app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
}

/**
 * Create a TraceRun with LlmGeneration step type for testing
 */
function createLlmGenerationTraceRun(
    EvaluationRun $evaluationRun,
    Turn $turn,
    string $generatedContent = 'Generated response from LLM',
): TraceRun {
    return TraceRun::create([
        'evaluation_run_id' => $evaluationRun->id,
        'turn_id' => $turn->id,
        'step_type' => TraceStepType::LlmGeneration,
        'input_data' => null,
        'output_data' => new ConverseWithBedrockOutputData(
            content: $generatedContent,
        ),
        'started_at' => now()->format('Y-m-d H:i:s.u'),
        'finished_at' => now()->format('Y-m-d H:i:s.u'),
    ]);
}

it('processes an evaluation run with a single example and evaluator successfully', function () {
    setupMockEvaluatorClient(1);

    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();
    $turn = Turn::factory()->create([
        'example_id' => $example->id,
        'turn_number' => 1,
        'query' => 'What lenders support boats?',
        'expected_answer' => 'AMMF, Finance 1, Now Finance',
    ]);
    $dataset->examples()->attach($example);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::ReadyForEvaluation,
        'evaluators' => [Evaluator::CountCorrectLenders],
    ]);

    createLlmGenerationTraceRun($evaluationRun, $turn, 'AMMF, Now Finance');

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->assertSuccessful();

    expect(EvaluatorResult::count())->toBe(1);

    $result = EvaluatorResult::first();
    expect($result->evaluation_run_id)->toBe($evaluationRun->id);
    expect($result->example_id)->toBe($example->id);
    expect($result->evaluator)->toBe(Evaluator::CountCorrectLenders->value);
    expect($result->score_name)->toBe('count_correct_lenders');
    expect($result->score_value)->toBe(1.0);
    expect($result->started_at)->not()->toBeNull();
    expect($result->finished_at)->not()->toBeNull();

    $evaluationRun->refresh();
    expect($evaluationRun->status)->toBe(EvaluationRunStatus::Completed);
    expect($evaluationRun->evaluation_started_at)->not()->toBeNull();
    expect($evaluationRun->evaluation_finished_at)->not()->toBeNull();
    expect($evaluationRun->finished_at)->not()->toBeNull();
});

it('processes multiple examples successfully', function () {
    setupMockEvaluatorClient(3);

    $dataset = Dataset::factory()->create();

    $example1 = Example::factory()->create();
    $turn1 = Turn::factory()->create(['example_id' => $example1->id]);

    $example2 = Example::factory()->create();
    $turn2 = Turn::factory()->create(['example_id' => $example2->id]);

    $example3 = Example::factory()->create();
    $turn3 = Turn::factory()->create(['example_id' => $example3->id]);

    $dataset->examples()->attach([$example1->id, $example2->id, $example3->id]);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::ReadyForEvaluation,
        'evaluators' => [Evaluator::CountCorrectLenders],
    ]);

    createLlmGenerationTraceRun($evaluationRun, $turn1);
    createLlmGenerationTraceRun($evaluationRun, $turn2);
    createLlmGenerationTraceRun($evaluationRun, $turn3);

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->expectsOutputToContain('Processing example 1/3')
        ->expectsOutputToContain('Processing example 2/3')
        ->expectsOutputToContain('Processing example 3/3')
        ->assertSuccessful();

    expect(EvaluatorResult::count())->toBe(3);
});

it('processes multiple evaluators for each example', function () {
    // 2 examples × 2 evaluators = 4 evaluator calls
    setupMockEvaluatorClient(4);

    $dataset = Dataset::factory()->create();

    $example1 = Example::factory()->create();
    $turn1 = Turn::factory()->create(['example_id' => $example1->id]);

    $example2 = Example::factory()->create();
    $turn2 = Turn::factory()->create(['example_id' => $example2->id]);

    $dataset->examples()->attach([$example1->id, $example2->id]);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::ReadyForEvaluation,
        'evaluators' => [Evaluator::CountCorrectLenders, Evaluator::CountIncorrectLenders],
    ]);

    createLlmGenerationTraceRun($evaluationRun, $turn1);
    createLlmGenerationTraceRun($evaluationRun, $turn2);

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->expectsOutputToContain('count-correct-lenders')
        ->expectsOutputToContain('count-incorrect-lenders')
        ->assertSuccessful();

    expect(EvaluatorResult::count())->toBe(4);

    // Verify we have results for both evaluators
    expect(EvaluatorResult::where('evaluator', Evaluator::CountCorrectLenders->value)->count())->toBe(2);
    expect(EvaluatorResult::where('evaluator', Evaluator::CountIncorrectLenders->value)->count())->toBe(2);
});

it('displays evaluator information in output', function () {
    setupMockEvaluatorClient(1);

    $dataset = Dataset::factory()->create(['name' => 'Test Evaluation Dataset']);
    $example = Example::factory()->create();
    $turn = Turn::factory()->create(['example_id' => $example->id]);
    $dataset->examples()->attach($example);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::ReadyForEvaluation,
        'evaluators' => [Evaluator::CountCorrectLenders],
    ]);

    createLlmGenerationTraceRun($evaluationRun, $turn);

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->expectsOutputToContain("Running evaluators for evaluation run: {$evaluationRun->id}")
        ->expectsOutputToContain('Dataset: Test Evaluation Dataset')
        ->expectsOutputToContain('Total examples: 1')
        ->expectsOutputToContain('Evaluators: count-correct-lenders')
        ->expectsOutputToContain('Evaluation complete. Total results created: 1')
        ->assertSuccessful();
});

it('fails when evaluation run does not exist', function () {
    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => '999999'])
        ->assertFailed();
})->throws(ModelNotFoundException::class);

it('fails when evaluation run has no evaluators', function () {
    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();
    Turn::factory()->create(['example_id' => $example->id]);
    $dataset->examples()->attach($example);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::ReadyForEvaluation,
        'evaluators' => null,
    ]);

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->expectsOutputToContain('Evaluation run has no evaluators configured')
        ->assertFailed();
});

it('fails when evaluation run has empty evaluators array', function () {
    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();
    Turn::factory()->create(['example_id' => $example->id]);
    $dataset->examples()->attach($example);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::ReadyForEvaluation,
        'evaluators' => [],
    ]);

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->expectsOutputToContain('Evaluation run has no evaluators configured')
        ->assertFailed();
});

it('fails when dataset has no examples', function () {
    $dataset = Dataset::factory()->create();

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::ReadyForEvaluation,
        'evaluators' => [Evaluator::CountCorrectLenders],
    ]);

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->expectsOutputToContain('Dataset has no examples')
        ->assertFailed();
});

it('fails when evaluation run status is not ReadyForEvaluation', function () {
    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();
    Turn::factory()->create(['example_id' => $example->id]);
    $dataset->examples()->attach($example);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::Pending,
        'evaluators' => [Evaluator::CountCorrectLenders],
    ]);

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->expectsOutputToContain('Evaluation run is not ready for evaluation. Current status: pending')
        ->assertFailed();
});

it('fails when evaluation run status is Completed', function () {
    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();
    Turn::factory()->create(['example_id' => $example->id]);
    $dataset->examples()->attach($example);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::Completed,
        'evaluators' => [Evaluator::CountCorrectLenders],
    ]);

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->expectsOutputToContain('Evaluation run is not ready for evaluation. Current status: completed')
        ->assertFailed();
});

it('warns when no LlmGeneration trace run found for an example', function () {
    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();
    Turn::factory()->create(['example_id' => $example->id]);
    $dataset->examples()->attach($example);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::ReadyForEvaluation,
        'evaluators' => [Evaluator::CountCorrectLenders],
    ]);

    // No TraceRun created - should warn and continue

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->expectsOutputToContain("No LlmGeneration trace run found for example {$example->id}")
        ->assertSuccessful();

    expect(EvaluatorResult::count())->toBe(0);

    $evaluationRun->refresh();
    expect($evaluationRun->status)->toBe(EvaluationRunStatus::Completed);
});

it('continues processing when an evaluator throws an exception', function () {
    // First evaluator call will fail, second will succeed
    $mockHandler = new MockHandler([
        new Exception('Simulated evaluator failure'),
        createEvaluatorResult(5),
    ]);

    $bedrockRuntimeClient = new BedrockRuntimeClient([
        'version' => 'latest',
        'region' => 'us-east-1',
        'handler' => $mockHandler,
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
    ]);
    app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);

    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();
    $turn = Turn::factory()->create(['example_id' => $example->id]);
    $dataset->examples()->attach($example);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::ReadyForEvaluation,
        'evaluators' => [Evaluator::CountCorrectLenders, Evaluator::CountIncorrectLenders],
    ]);

    createLlmGenerationTraceRun($evaluationRun, $turn);

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->expectsOutputToContain('count-correct-lenders failed: Simulated evaluator failure')
        ->expectsOutputToContain('count-incorrect-lenders')
        ->assertSuccessful();

    // Only one result created (second evaluator succeeded)
    expect(EvaluatorResult::count())->toBe(1);
    expect(EvaluatorResult::first()->evaluator)->toBe(Evaluator::CountIncorrectLenders->value);
});

it('stores trace_run_id in evaluator result', function () {
    setupMockEvaluatorClient(1);

    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();
    $turn = Turn::factory()->create(['example_id' => $example->id]);
    $dataset->examples()->attach($example);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::ReadyForEvaluation,
        'evaluators' => [Evaluator::CountCorrectLenders],
    ]);

    $traceRun = createLlmGenerationTraceRun($evaluationRun, $turn);

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->assertSuccessful();

    $result = EvaluatorResult::first();
    expect($result->trace_run_id)->toBe($traceRun->id);
});

it('stores generated_output from evaluator in result', function () {
    setupMockEvaluatorClient(1);

    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();
    $turn = Turn::factory()->create(['example_id' => $example->id]);
    $dataset->examples()->attach($example);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::ReadyForEvaluation,
        'evaluators' => [Evaluator::CountCorrectLenders],
    ]);

    createLlmGenerationTraceRun($evaluationRun, $turn);

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->assertSuccessful();

    $result = EvaluatorResult::first();
    expect($result->generated_output)->toContain('<scratchpad>');
    expect($result->generated_output)->toContain('<score>');
});

it('processes examples with multiple evaluators showing all scores', function () {
    setupMockEvaluatorClient(2);

    $dataset = Dataset::factory()->create();
    $example = Example::factory()->create();
    $turn = Turn::factory()->create(['example_id' => $example->id]);
    $dataset->examples()->attach($example);

    $evaluationRun = EvaluationRun::factory()->create([
        'dataset_id' => $dataset->id,
        'status' => EvaluationRunStatus::ReadyForEvaluation,
        'evaluators' => [Evaluator::CountCorrectLenders, Evaluator::CountIncorrectLenders],
    ]);

    createLlmGenerationTraceRun($evaluationRun, $turn);

    $this
        ->artisan('insights:run-evaluators', ['evaluation-run-id' => $evaluationRun->id])
        ->expectsOutputToContain('count-correct-lenders: count_correct_lenders =')
        ->expectsOutputToContain('count-incorrect-lenders: count_incorrect_lenders =')
        ->assertSuccessful();

    expect(EvaluatorResult::count())->toBe(2);
});
