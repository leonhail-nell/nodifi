<?php

declare(strict_types=1);

namespace App\Console\Commands\Insights;

use App\Insights\Data\EvaluatorTurnData;
use App\Insights\Enums\EvaluationRunStatus;
use App\Insights\Enums\Evaluator;
use App\Insights\Enums\TraceStepType;
use App\Models\Evaluations\EvaluationRun;
use App\Models\Evaluations\EvaluatorResult;
use App\Models\Evaluations\Example;
use App\Models\Evaluations\TraceRun;
use App\Models\Evaluations\Turn;
use Exception;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

#[Signature('insights:run-evaluators {evaluation-run-id : The evaluation run ID to process}')]
#[Description('Run evaluators against the trace data from an evaluation run')]
final class RunEvaluators extends Command
{
    public function handle(): int
    {
        /** @var EvaluationRun $evaluationRun */
        $evaluationRun = EvaluationRun::with(['dataset.examples.turns'])
            ->findOrFail($this->argument('evaluation-run-id'));

        $evaluators = $evaluationRun->evaluators;

        if ($evaluators === null || $evaluators->isEmpty()) {
            $this->error('Evaluation run has no evaluators configured');

            return self::FAILURE;
        }

        $dataset = $evaluationRun->dataset;

        if ($dataset === null) {
            $this->error('Evaluation run has no dataset');

            return self::FAILURE;
        }

        $examples = $dataset->examples;

        if ($examples->isEmpty()) {
            $this->error('Dataset has no examples');

            return self::FAILURE;
        }

        if ($evaluationRun->status !== EvaluationRunStatus::ReadyForEvaluation) {
            $this->error('Evaluation run is not ready for evaluation. Current status: '.$evaluationRun->status?->value);

            return self::FAILURE;
        }

        $this->info("Running evaluators for evaluation run: {$evaluationRun->id}");
        $this->info("Dataset: {$dataset->name}");
        $this->info("Total examples: {$examples->count()}");
        $this->info('Evaluators: '.$evaluators->map(fn (Evaluator $e) => $e->value)->implode(', '));
        $this->newLine();

        $evaluationRun->update([
            'evaluation_started_at' => now()->format('Y-m-d H:i:s.u'),
        ]);

        $totalResults = 0;

        foreach ($examples as $exampleIndex => $example) {
            $this->info('Processing example '.($exampleIndex + 1)."/{$examples->count()}: {$example->id}");

            foreach ($evaluators as $evaluator) {
                /** @var Evaluator $evaluator */
                $totalResults += $this->processEvaluator($example, $evaluator, $evaluationRun);
            }
        }

        $evaluationRun->update([
            'status' => EvaluationRunStatus::Completed,
            'evaluation_finished_at' => now()->format('Y-m-d H:i:s.u'),
            'finished_at' => now()->format('Y-m-d H:i:s.u'),
        ]);

        $this->newLine();
        $this->info("Evaluation complete. Total results created: {$totalResults}");

        return self::SUCCESS;
    }

    private function processEvaluator(Example $example, Evaluator $evaluator, EvaluationRun $evaluationRun): int
    {
        $this->info("\tRunning evaluator: {$evaluator->value}");

        try {
            $startedAt = now()->format('Y-m-d H:i:s.u');

            $traceRun = $this->getLlmGenerationTraceRun($example, $evaluationRun);

            if ($traceRun === null) {
                $this->warn("\t⚠ No LlmGeneration trace run found for example {$example->id}");

                return 0;
            }

            $turn = $traceRun->turn;

            if ($turn === null) {
                $this->warn("\t⚠ No turn found for trace run {$traceRun->id}");

                return 0;
            }

            $generatedResponse = $traceRun->asConverseWithBedrockOutput()->content ?? '';
            $turns = $this->buildEvaluatorTurns($turn, $generatedResponse);

            $resultData = $evaluator->resolve()->evaluate($turns);

            $finishedAt = now()->format('Y-m-d H:i:s.u');

            EvaluatorResult::create([
                'evaluation_run_id' => $evaluationRun->id,
                'example_id' => $example->id,
                'trace_run_id' => $traceRun->id,
                'evaluator' => $resultData->evaluator->value,
                'score_name' => $resultData->scoreName,
                'score_value' => $resultData->scoreValue,
                'generated_output' => $resultData->generatedOutput,
                'started_at' => $startedAt,
                'finished_at' => $finishedAt,
            ]);

            $this->info("\t✓ {$evaluator->value}: {$resultData->scoreName} = {$resultData->scoreValue}");

            return 1;
        } catch (Exception $e) {
            $this->error("\t✗ {$evaluator->value} failed: {$e->getMessage()}");

            return 0;
        }
    }

    private function getLlmGenerationTraceRun(Example $example, EvaluationRun $evaluationRun): ?TraceRun
    {
        return TraceRun::where('evaluation_run_id', $evaluationRun->id)
            ->where('step_type', TraceStepType::LlmGeneration)
            ->whereHas('turn', fn ($query) => $query->where('example_id', $example->id))
            ->with('turn')
            ->orderBy('id')
            ->first();
    }

    /**
     * @return Collection<int, EvaluatorTurnData>
     */
    private function buildEvaluatorTurns(Turn $turn, string $generatedResponse): Collection
    {
        $turnData = new EvaluatorTurnData(
            turnNumber: $turn->turn_number,
            query: $turn->query ?? '',
            expectedAnswer: $turn->expected_answer ?? '',
            generatedResponse: $generatedResponse,
        );

        return collect([$turnData]);
    }
}
