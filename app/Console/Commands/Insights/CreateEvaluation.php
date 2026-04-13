<?php

declare(strict_types=1);

namespace App\Console\Commands\Insights;

use App\Insights\Actions\ConverseWithBedrock;
use App\Insights\Actions\DecomposeQuery;
use App\Insights\Actions\RetrieveQueries;
use App\Insights\Data\BedrockRetrieveResult;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Models\Application\InsightsInteraction;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use App\User;
use Exception;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\LazyCollection;
use Str;

#[Signature('insights:create-evaluation-output
        {knowledge-base-identifier : The knowledge base identifier to use}
        {application-type=Consumer Asset : The application type to use}
        {input-file=storage/evaluation/dataset.jsonl : The file to use for processing}
        {output-file=storage/evaluation/dataset_with_outputs.jsonl : The file to write the output to}
    ')]
#[Description('Creates an evaluation output')]
final class CreateEvaluation extends Command
{
    protected InsightsInteraction $interaction;

    public function __construct(
        private ConverseWithBedrock $converseWithBedrock,
        private DecomposeQuery $decomposeQuery,
        private RetrieveQueries $retrieveQueries,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Starting evaluation processing...');

        $inputFile = $this->argument('input-file');
        $outputFile = $this->argument('output-file');

        $conversations = $this->parseJsonlFile($inputFile);
        $this->info('Parsing complete! Total conversations: '.$conversations->count());

        $output = DB::transaction(function () use ($conversations) {
            $this->interaction = $this->createRequiredModels();

            $this->info('Parsing complete! Total conversations: '.$conversations->count());

            $processedConversations = $this->processConversations($conversations);

            DB::rollBack();

            return $processedConversations;
        });

        $this->writeJsonlFile($outputFile, $output);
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

                $queries = $this->decomposeQuery->__invoke($content, $this->interaction);

                /** @var ApplicationType $applicationType */
                $applicationType = $this->interaction->application_types?->first() ?? throw new Exception('No application type found');

                $retrieveResults = $this->retrieveQueries->__invoke(
                    queries: $queries,
                    knowledgeBase: KnowledgeBase::LenderFacets,
                    applicationType: $applicationType
                );

                $assistantResponse = $this->generateAssistantResponse($content, $retrieveResults);

                $turn['output'] = $this->buildOutputStructure($assistantResponse, $retrieveResults);

                $this->info('Turn processed successfully');

                return $turn;
            } catch (Exception $e) {
                $this->error("Failed to process turn: {$e->getMessage()}");

                throw $e;
            }
        });
    }

    private function generateAssistantResponse(string $content, Collection $documents): string
    {
        $result = $this->converseWithBedrock->converse(
            content: $content,
            interaction: $this->interaction,
            retrieveResults: $documents,
        );

        $fullResponse = $result->get('output')['message']['content'][0]['text'];

        return Str::of($fullResponse)
            ->betweenFirst('<response>', '</response>')
            ->toString();
    }

    private function createRequiredModels(): InsightsInteraction
    {
        $user = User::create(['email' => 'evaluation@nodifi.internal']);

        return InsightsInteraction::create([
            'user_id' => $user->id,
            'insight' => Insight::KnowledgeBase,
            'llm_model' => LlmModel::ClaudeSonnet4,
            'knowledge_base' => KnowledgeBase::LenderFacets,
            'application_types' => [$this->argument('application-type')],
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
        return $results->map(fn (BedrockRetrieveResult $result) => [
            'content' => ['text' => $result->text],
            'metadata' => [
                'lender' => $result->metadata->lender,
                'facet_name' => $result->metadata->facetName,
                'source_id' => $result->metadata->sourceId,
                'facet_type' => $result->metadata->facetType,
                'loan_type' => $result->metadata->loanType,
                'applicant_type' => $result->metadata->applicantType,
            ],
        ])->values()->toArray();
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
