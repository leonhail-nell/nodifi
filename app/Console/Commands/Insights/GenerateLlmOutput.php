<?php

declare(strict_types=1);

namespace App\Console\Commands\Insights;

use App\Insights\Enums\EvaluationRunStatus;
use App\Insights\Enums\Evaluator;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Enums\Role;
use App\Insights\Pipelines\KnowledgeBaseMessage;
use App\Insights\Pipelines\KnowledgeBaseRag;
use App\Insights\Pipelines\KnowledgeBaseRagContext;
use App\Models\Evaluations\Dataset;
use App\Models\Evaluations\EvaluationRun;
use App\Models\Evaluations\Example;
use App\Models\Evaluations\Turn;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Exception;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('insights:generate-llm-output {dataset-id : The dataset ID to process}')]
#[Description('Process evaluation datasets through the KnowledgeBaseRag pipeline')]
final class GenerateLlmOutput extends Command
{
    public function __construct(
        private readonly KnowledgeBaseRag $knowledgeBaseRag,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $dataset = Dataset::with('examples.turns')
            ->findOrFail($this->argument('dataset-id'));

        if ($dataset->examples->isEmpty()) {
            $this->error('Dataset has no examples');

            return self::FAILURE;
        }

        $this->info("Processing dataset: {$dataset->name}");
        $this->info("Total examples: {$dataset->examples->count()}");

        $evaluationRun = EvaluationRun::create([
            'dataset_id' => $dataset->id,
            'status' => EvaluationRunStatus::Pending,
            'evaluators' => [Evaluator::CountCorrectLenders, Evaluator::CountIncorrectLenders],
            'config' => [
                'knowledge_base' => KnowledgeBase::LenderFacets->value,
                'llm_model' => LlmModel::ClaudeSonnet4->value,
                'temperature' => 0.2,
                'number_of_retrieval_results' => 20,
            ],
            'started_at' => now()->format('Y-m-d H:i:s.u'),
            'inference_started_at' => now()->format('Y-m-d H:i:s.u'),
        ]);

        $this->info("Created evaluation run: {$evaluationRun->id}");
        $this->displayConfiguration($evaluationRun);

        foreach ($dataset->examples as $exampleIndex => $example) {
            $exampleLabel = $example->turns->count() === 1 ? 'single-turn' : "{$example->turns->count()}-turn";
            $this->info('Processing example '.($exampleIndex + 1)."/{$dataset->examples->count()} ({$exampleLabel} conversation): {$example->id}");

            $this->processExample($example, $evaluationRun);
        }

        $evaluationRun->update([
            'status' => EvaluationRunStatus::ReadyForEvaluation,
            'inference_finished_at' => now()->format('Y-m-d H:i:s.u'),
        ]);

        $this->info("Evaluation run completed: {$evaluationRun->id}");
        $this->info("Total trace runs created: {$evaluationRun->traceRuns()->count()}");

        return self::SUCCESS;
    }

    private function displayConfiguration(EvaluationRun $evaluationRun): void
    {
        $config = $evaluationRun->config ?? [];

        $this->info('Configuration:');
        $this->info("\tKnowledge Base: ".($config['knowledge_base'] ?? 'default'));
        $this->info("\tApplication Types: ".(
            ! empty($config['application_types'])
                ? (is_array($config['application_types']) ? implode(', ', $config['application_types']) : $config['application_types'])
                : 'default'
        ));
        $this->info("\tLLM Model: ".($config['llm_model'] ?? 'default'));
        $this->info("\tTemperature: ".($config['temperature'] ?? 'default'));
        $this->info("\tRetrieval Results: ".($config['number_of_retrieval_results'] ?? 'default'));
    }

    private function processExample(Example $example, EvaluationRun $evaluationRun): void
    {
        $conversationHistory = collect();

        foreach ($example->turns as $turnIndex => $turn) {
            $this->info("\tProcessing turn ".($turnIndex + 1)."/{$example->turns->count()}: {$turn->query}");

            try {
                $context = $this->processTurn($example, $turn, $evaluationRun, $conversationHistory);

                $this->info("\t✓ Turn {$turn->id} completed");

                $conversationHistory->push(new KnowledgeBaseMessage(
                    role: Role::User,
                    content: $context->llmInput ?? '',
                ));

                $conversationHistory->push(new KnowledgeBaseMessage(
                    role: Role::Assistant,
                    content: $context->response ?? '',
                ));
            } catch (Exception $e) {
                $this->error("\t✗ Turn {$turn->id} failed: {$e->getMessage()}");

                break;
            }
        }

        $this->info("Completed example {$example->id} ({$example->turns->count()} turns)");
    }

    private function processTurn(Example $example, Turn $turn, EvaluationRun $evaluationRun, $conversationHistory): KnowledgeBaseRagContext
    {
        $context = $this->buildContext($example, $turn, $evaluationRun, $conversationHistory);

        $context->evaluationRunId = $evaluationRun->id;
        $context->turnId = (string) $turn->id;

        return $this->knowledgeBaseRag->__invoke($context);
    }

    private function buildContext(Example $example, Turn $turn, EvaluationRun $evaluationRun, $conversationHistory): KnowledgeBaseRagContext
    {
        $config = $evaluationRun->config ?? [];

        return new KnowledgeBaseRagContext(
            interactionMessageId: null,
            userQuery: $turn->query,
            conversationHistory: $conversationHistory,
            numberOfRetrievalResults: $config['number_of_retrieval_results'],
            knowledgeBase: KnowledgeBase::tryFrom($config['knowledge_base']),
            applicationType: ApplicationType::tryFrom($example->config['applicationType'] ?? throw new Exception('Example missing application type in config')),
            llmModel: LlmModel::tryFrom($config['llm_model']),
            temperature: $config['temperature'],
            stream: false,
        );
    }
}
