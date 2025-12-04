<?php

declare(strict_types=1);

namespace App\Insights\Pipelines\Actions;

use App\Insights\Contracts\TraceableAction;
use App\Insights\Data\BedrockRetrieveResult;
use App\Insights\Data\TraceInputs\RetrieveQueriesInputData;
use App\Insights\Data\TraceOutputs\RetrieveQueriesOutputData;
use App\Insights\Enums\TraceStepType;
use App\Insights\Pipelines\KnowledgeBaseRagContext;
use App\Nodifi\BrokerBible\Enums\ApplicantType;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use App\Nodifi\BrokerBible\Enums\LoanType;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Closure;
use GuzzleHttp\Promise\Utils;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

final readonly class RetrieveQueriesAction implements TraceableAction
{
    public function __construct(
        private BedrockAgentRuntimeClient $bedrockAgentRuntimeClient,
    ) {}

    public function __invoke(KnowledgeBaseRagContext $context, Closure $next): KnowledgeBaseRagContext
    {
        Log::info('Starting retrieval with decomposition', [
            'query_count' => count($context->decomposedQueries ?? []),
            'knowledge_base' => $context->knowledgeBase?->value,
            'queries' => $context->decomposedQueries,
        ]);

        if (empty($context->decomposedQueries)) {
            throw new RuntimeException('No decomposed queries available for retrieval');
        }

        try {
            $results = $this->executeParallelRetrievals($context);

            $finalResults = $this->deduplicateResults($results);

            Log::info('Retrieval with decomposition completed', [
                'results' => $finalResults->toArray(),
            ]);

            return $next($context->withRetrievalResults(
                retrievalResults: $finalResults,
            ));
        } catch (Throwable $e) {
            Log::error('Retrieval with decomposition failed', [
                'error' => $e->getMessage(),
                'query_count' => count($context->decomposedQueries ?? []),
                'knowledge_base' => $context->knowledgeBase?->value,
                'stack_trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    public function traceStepType(): TraceStepType
    {
        return TraceStepType::Retrieval;
    }

    public function traceInputData(KnowledgeBaseRagContext $context): RetrieveQueriesInputData
    {
        return RetrieveQueriesInputData::fromKnowledgeBaseRagContext($context);
    }

    public function traceOutputData(KnowledgeBaseRagContext $result): RetrieveQueriesOutputData
    {
        return RetrieveQueriesOutputData::fromKnowledgeBaseRagContext($result);
    }

    private function executeParallelRetrievals(KnowledgeBaseRagContext $context): Collection
    {
        Log::debug('Creating parallel retrieval promises', [
            'query_count' => count($context->decomposedQueries ?? []),
        ]);

        $promises = collect($context->decomposedQueries)->map(function (string $query) use ($context) {
            return $this->bedrockAgentRuntimeClient->retrieveAsync($this->buildRetrieveRequest($context, $query));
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

    private function buildRetrieveRequest(KnowledgeBaseRagContext $context, string $query): array
    {
        if ($context->knowledgeBase === null) {
            throw new InvalidArgumentException('Knowledge base is required for retrieval');
        }

        if ($context->applicationType === null) {
            throw new InvalidArgumentException('Application type is required for retrieval');
        }

        $request = [
            'retrievalQuery' => [
                'text' => $query,
            ],
            'retrievalConfiguration' => [
                'vectorSearchConfiguration' => [
                    'overrideSearchType' => 'HYBRID',
                    'numberOfResults' => $context->numberOfRetrievalResults ?? 20,
                    'filter' => $this->filterForApplicationType($context->applicationType),
                ],
            ],
            'knowledgeBaseId' => $context->knowledgeBase->toBedrockKnowledgeBaseId(),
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
