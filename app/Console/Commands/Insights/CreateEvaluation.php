<?php

declare(strict_types=1);

namespace App\Console\Commands\Insights;

use App\Insights\Actions\ConverseWithBedrock;
use App\Insights\Actions\RetrieveKnowledgeBaseDocuments;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Models\Application\InsightsInteraction;
use App\Tenant;
use App\User;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\LazyCollection;

final class CreateEvaluation extends Command
{
    protected $signature = 'insights:create-evaluation-output
        {knowledge-base-identifier : The knowledge base identifier to use}
        {prompt : The ID of the prompt to use when generating a response}
        {input-file=storage/evaluation/dataset.jsonl : The file to use for processing}
        {output-file=storage/evaluation/dataset_with_outputs.jsonl : The file to write the output to}
    ';

    protected $description = 'Creates an evaluation output';

    public function __construct(
        private RetrieveKnowledgeBaseDocuments $retrieveKnowledgeBaseDocuments,
        private ConverseWithBedrock $converseWithBedrock,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $tenant = Tenant::find('app') ?? Tenant::first();

        if (! $tenant) {
            throw new Exception('Tenant not found');
        }

        tenancy()->initialize($tenant);

        $this->info('Starting evaluation processing...');

        $inputFile = $this->argument('input-file');
        $outputFile = $this->argument('output-file');

        $conversations = $this->parseJsonlFile($inputFile);
        $this->info('Parsing complete! Total conversations: '.$conversations->count());

        $processedConversations = $this->processConversations($conversations);

        $this->writeJsonlFile($outputFile, $processedConversations);
        $this->info('Processing complete! Output written to: '.$outputFile);

        return self::SUCCESS;
    }

    private function processConversations(LazyCollection $conversations): Collection
    {
        $processedConversations = collect();
        $totalCount = $conversations->count();

        $conversations->each(function (array $conversation, int $index) use (&$processedConversations, $totalCount) {
            $conversationNumber = $index + 1;
            $this->info("Processing conversation {$conversationNumber}/{$totalCount}");

            $conversation['conversationTurns'] = $this->processConversationTurns(
                collect($conversation['conversationTurns'])
            )->toArray();

            $processedConversations->push($conversation);
        });

        return $processedConversations;
    }

    private function processConversationTurns(Collection $turns): Collection
    {
        return $turns->map(function (array $turn, int $index) use ($turns) {
            $turnNumber = $index + 1;
            $this->info("Processing turn {$turnNumber}/{$turns->count()}");

            try {
                $content = $turn['prompt']['content'][0]['text'];
                $documents = $this->retrieveKnowledgeBaseDocuments($content);
                $assistantResponse = $this->generateAssistantResponse($content, $documents);

                $turn['output'] = $this->buildOutputStructure($assistantResponse, $documents);

                $this->info('Turn processed successfully');

                return $turn;
            } catch (Exception $e) {
                $this->error("Failed to process turn: {$e->getMessage()}");

                throw $e;
            }
        });
    }

    private function retrieveKnowledgeBaseDocuments(string $content): Collection
    {
        return $this->retrieveKnowledgeBaseDocuments->__invoke(
            content: $content,
            knowledgeBase: KnowledgeBase::LenderFacets
        );
    }

    private function generateAssistantResponse(string $content, Collection $documents): string
    {
        return DB::transaction(function () use ($content, $documents) {
            $interaction = $this->createRequiredModels();

            $result = $this->converseWithBedrock->converse(
                content: $content,
                interaction: $interaction,
                retrieveResults: $documents,
            );

            DB::rollBack();

            return $result->get('output')['message']['content'][0]['text'];
        });
    }

    private function createRequiredModels(): InsightsInteraction
    {
        $user = User::create(['email' => 'evaluation@nodifi.internal']);

        return InsightsInteraction::create([
            'user_id' => $user->id,
            'insights_interaction_prompt_id' => $this->argument('prompt'),
            'insight' => Insight::KnowledgeBase,
            'llm_model' => LlmModel::ClaudeSonnet4,
            'knowledge_base' => KnowledgeBase::LenderFacets,
        ]);
    }

    private function buildOutputStructure(string $assistantResponse, Collection $results): array
    {
        return [
            'text' => $assistantResponse,
            'knowledgeBaseIdentifier' => $this->argument('knowledge-base-identifier'),
            'retrievedPassages' => [
                'retrievalResults' => $this->formatRetrievalResults($results),
            ],
        ];
    }

    private function formatRetrievalResults(Collection $results): array
    {
        return $results->map(fn (\App\Insights\Data\BedrockRetrieveResult $result) => [
            'content' => ['text' => $result->text],
            'metadata' => [
                'lender' => $result->metadata->lender,
                'facet_name' => $result->metadata->facetName,
                'source_id' => $result->metadata->sourceId,
                'facet_type' => $result->metadata->facetType,
                'loan_type' => $result->metadata->loanType,
                'applicant_type' => $result->metadata->applicantType,
            ],
        ])->toArray();
    }

    private function parseJsonlFile(string $filePath): LazyCollection
    {
        return File::lines($filePath)
            ->map(fn (string $line) => json_decode($line, true))
            ->filter()
            ->values();
    }

    private function writeJsonlFile(string $filePath, Collection $data): void
    {
        $jsonLines = $data
            ->map(fn (array $item) => json_encode($item))
            ->implode("\n");

        File::put($filePath, $jsonLines);
    }
}
