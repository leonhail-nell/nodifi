<?php

declare(strict_types=1);

namespace App\Insights\Actions;

use App\Insights\Data\BedrockRetrieveResult;
use App\Insights\Enums\KnowledgeBase;
use App\Nodifi\BrokerBible\Enums\ApplicantType;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use App\Nodifi\BrokerBible\Enums\LoanType;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use GuzzleHttp\Promise\Utils;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Throwable;

final readonly class RetrieveQueries
{
    public function __construct(
        private BedrockAgentRuntimeClient $bedrockAgentRuntimeClient,
    ) {}

    public function __invoke(Collection $queries, KnowledgeBase $knowledgeBase, ApplicationType $applicationType): Collection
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
            $results = $this->executeParallelRetrievals($queries, $knowledgeBase, $applicationType);

            $finalResults = $this->deduplicateResults($results);

            Log::info('Retrieval with decomposition completed', [
                'results' => $finalResults->toArray(),
            ]);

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

    private function executeParallelRetrievals(Collection $queries, KnowledgeBase $knowledgeBase, ApplicationType $applicationType): Collection
    {
        Log::debug('Creating parallel retrieval promises', [
            'query_count' => $queries->count(),
        ]);

        $promises = $queries->map(function (string $query) use ($knowledgeBase, $applicationType) {
            return $this->bedrockAgentRuntimeClient->retrieveAsync($this->buildRetrieveRequest($knowledgeBase, $query, $applicationType));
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
            ->map(BedrockRetrieveResult::fromBedrockResult(...));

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

    private function buildRetrieveRequest(KnowledgeBase $knowledgeBase, string $content, ApplicationType $applicationType): array
    {
        $request = [
            'retrievalQuery' => [
                'text' => $content,
            ],
            'retrievalConfiguration' => [
                'vectorSearchConfiguration' => [
                    'overrideSearchType' => 'HYBRID',
                    'numberOfResults' => 20,
                    'filter' => $this->filterForApplicationType($applicationType),
                ],
            ],
            'knowledgeBaseId' => $knowledgeBase->toBedrockKnowledgeBaseId(),
        ];

        Log::debug('Built Bedrock retrieve request', $request);

        return $request;
    }

    private function filterForApplicationType(ApplicationType $applicationType): array
    {
        [$applicantType, $loanType] = match ($applicationType) {
            ApplicationType::ConsumerAsset => [ApplicantType::Consumer, LoanType::Secured],
            ApplicationType::PersonalLoan => [ApplicantType::Consumer, LoanType::Unsecured],
            ApplicationType::CommercialAsset => [ApplicantType::Commercial, LoanType::Secured],
            ApplicationType::BusinessFunding => [ApplicantType::Commercial, LoanType::Unsecured],
            ApplicationType::NoDoc => [ApplicantType::Commercial, LoanType::NoDoc],
            default => throw new InvalidArgumentException("Unsupported ApplicationType: {$applicationType->value}"),
        };

        return $this->buildMetadataFilter($applicantType, $loanType);
    }

    private function buildMetadataFilter(ApplicantType $applicantType, LoanType $loanType): array
    {
        return [
            'andAll' => [
                [
                    'equals' => [
                        'key' => 'applicant_type',
                        'value' => $applicantType->value,
                    ],
                ],
                [
                    'equals' => [
                        'key' => 'loan_type',
                        'value' => $loanType->value,
                    ],
                ],
            ],
        ];
    }
}
