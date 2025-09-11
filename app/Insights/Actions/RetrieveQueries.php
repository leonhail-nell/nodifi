<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Data\BedrockRetrieveResult;
use App\Insights\Enums\KnowledgeBase;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use GuzzleHttp\Promise\Utils;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Throwable;

final readonly class RetrieveQueries
{
    public function __construct(
        private BedrockAgentRuntimeClient $bedrockAgentRuntimeClient,
    ) {}

    public function __invoke(Collection $queries, KnowledgeBase $knowledgeBase): Collection
    {
        Log::info('Starting retrieval with decomposition', [
            'query_count' => $queries->count(),
            'knowledge_base' => $knowledgeBase->value,
            'queries' => $queries->toArray(),
        ]);

        if ($queries->isEmpty()) {
            Log::warning('No queries provided for retrieval');

            return collect();
        }

        try {
            $results = $this->executeParallelRetrievals($queries, $knowledgeBase);

            $finalResults = $this->deduplicateResults($results);

            return $finalResults;
        } catch (Throwable $e) {
            Log::error('Retrieval with decomposition failed', [
                'error' => $e->getMessage(),
                'query_count' => $queries->count(),
                'knowledge_base' => $knowledgeBase->value,
                'stack_trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    private function executeParallelRetrievals(Collection $queries, KnowledgeBase $knowledgeBase): Collection
    {
        Log::debug('Creating parallel retrieval promises', [
            'query_count' => $queries->count(),
        ]);

        $promises = $queries->map(function (string $query) use ($knowledgeBase) {
            return $this->bedrockAgentRuntimeClient->retrieveAsync($this->buildRetrieveRequest($knowledgeBase, $query));
        });

        $results = Utils::settle($promises->toArray())->wait();

        $fulfilled = collect($results)->where('state', 'fulfilled');
        $rejected = collect($results)->where('state', 'rejected');

        if ($rejected->isNotEmpty()) {
            Log::warning('Some retrieval requests failed', [
                'fulfilled_count' => $fulfilled->count(),
                'rejected_count' => $rejected->count(),
                'rejection_reasons' => $rejected->map(fn ($result) => [
                    'reason' => $result['reason']?->getMessage() ?? 'Unknown error',
                ])->toArray(),
            ]);
        }

        $bedrockResults = $fulfilled
            ->map(fn ($result) => $result['value'])
            ->flatMap(fn ($response) => collect($response['retrievalResults'] ?? []))
            ->map(BedrockRetrieveResult::fromArray(...));

        Log::info('Parallel retrievals completed', [
            'successful_requests' => $fulfilled->count(),
            'failed_requests' => $rejected->count(),
            'total_results' => $bedrockResults->count(),
        ]);

        return $bedrockResults;
    }

    private function deduplicateResults(Collection $allResults): Collection
    {
        Log::debug('Starting result deduplication', [
            'total_results' => $allResults->count(),
        ]);

        $resultsWithSourceId = $allResults
            ->filter(fn (BedrockRetrieveResult $result) => $result->metadata->sourceId !== null)
            ->unique('metadata.sourceId');

        Log::info('Results deduplicated', [
            'original_count' => $allResults->count(),
            'deduplicated_count' => $resultsWithSourceId->count(),
            'duplicates_removed' => $allResults->count() - $resultsWithSourceId->count(),
        ]);

        return $resultsWithSourceId;
    }

    private function buildRetrieveRequest(KnowledgeBase $knowledgeBase, string $content): array
    {
        $request = [
            'retrievalQuery' => [
                'text' => $content,
            ],
            'retrievalConfiguration' => [
                'vectorSearchConfiguration' => [
                    'overrideSearchType' => 'HYBRID',
                    'numberOfResults' => 20,
                ],
            ],
            'knowledgeBaseId' => $knowledgeBase->toBedrockKnowledgeBaseId(),
        ];

        Log::debug('Built Bedrock retrieve request', $request);

        return $request;
    }
}
