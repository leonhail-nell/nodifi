<?php

declare(strict_types=1);

use App\Insights\Actions\RetrieveQueries;
use App\Insights\Enums\KnowledgeBase;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Aws\MockHandler;
use Aws\Result;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

function createBedrockAgentClient(array $responses): BedrockAgentRuntimeClient
{
    $handler = new MockHandler($responses);

    return new BedrockAgentRuntimeClient([
        'version' => 'latest',
        'region' => 'ap-southeast-2',
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
        'handler' => $handler,
    ]);
}

function createRetrieveResponse(array $retrievalResults): Result
{
    return new Result([
        'retrievalResults' => $retrievalResults,
        'ResponseMetadata' => [
            'RequestId' => 'test-request-id-'.uniqid(),
            'HTTPStatusCode' => 200,
        ],
    ]);
}

function createRetrievalResult(string $text, array $metadata, float $score): array
{
    return [
        'content' => ['text' => $text],
        'metadata' => $metadata,
        'score' => $score,
    ];
}

describe(RetrieveQueries::class, function () {
    it('returns empty collection when given empty queries', function () {
        $bedrockClient = createBedrockAgentClient([]);

        $result = new RetrieveQueries($bedrockClient)->__invoke(collect(), KnowledgeBase::LenderFacets, ApplicationType::ConsumerAsset);

        expect($result)->toBeEmpty();
    });

    it('executes retrieval for multiple queries and returns combined results', function () {
        $query1Response = createRetrieveResponse([
            createRetrievalResult(
                'Result from query 1',
                ['lender' => 'Lender1', 'facet_name' => 'Facet1', 'source_id' => 1.0, 'facet_type' => 'type1', 'loan_type' => 'car', 'applicant_type' => 'individual', 'x-amz-bedrock-kb-chunk-id' => 'abc123'],
                0.8
            ),
        ]);

        $query2Response = createRetrieveResponse([
            createRetrievalResult(
                'Result from query 2',
                ['lender' => 'Lender2', 'facet_name' => 'Facet2', 'source_id' => 2.0, 'facet_type' => 'type2', 'loan_type' => 'personal', 'applicant_type' => 'individual', 'x-amz-bedrock-kb-chunk-id' => 'def456'],
                0.7
            ),
        ]);

        $bedrockClient = createBedrockAgentClient([$query1Response, $query2Response]);
        $queries = collect(['query 1', 'query 2']);
        $result = new RetrieveQueries($bedrockClient)->__invoke($queries, KnowledgeBase::LenderFacets, ApplicationType::ConsumerAsset);

        expect($result)
            ->toHaveCount(2)
            ->and($result->first()->text)->toBe('Result from query 1')
            ->and($result->last()->text)->toBe('Result from query 2');
    });

    it('deduplicates results by source ID keeping highest scored version', function () {
        $query1Response = createRetrieveResponse([
            createRetrievalResult(
                'First version',
                ['lender' => 'Lender1', 'facet_name' => 'Facet1', 'source_id' => 1.0, 'facet_type' => 'type1', 'loan_type' => 'car', 'applicant_type' => 'individual', 'x-amz-bedrock-kb-chunk-id' => 'abc123'],
                0.7
            ),
        ]);

        $query2Response = createRetrieveResponse([
            createRetrievalResult(
                'Better version',
                ['lender' => 'Lender1', 'facet_name' => 'Facet1', 'source_id' => 1.0, 'facet_type' => 'type1', 'loan_type' => 'car', 'applicant_type' => 'individual', 'x-amz-bedrock-kb-chunk-id' => 'abc123'],
                0.9
            ),
        ]);

        $bedrockClient = createBedrockAgentClient([$query1Response, $query2Response]);
        $queries = collect(['query 1', 'query 2']);
        $result = new RetrieveQueries($bedrockClient)->__invoke($queries, KnowledgeBase::LenderFacets, ApplicationType::ConsumerAsset);

        expect($result)
            ->toHaveCount(1)
            ->and($result->first()->text)->toBe('First version')
            ->and($result->first()->score)->toBe(0.7);
    });

    it('handles null source IDs in deduplication', function () {
        $queryResponse = createRetrieveResponse([
            createRetrievalResult(
                'Result with null source ID 1',
                ['lender' => 'Lender1', 'facet_name' => 'Facet1', 'source_id' => 123, 'facet_type' => 'type1', 'loan_type' => 'car', 'applicant_type' => 'individual', 'x-amz-bedrock-kb-chunk-id' => 'abc123'],
                0.8
            ),
            createRetrievalResult(
                'Result with null source ID 2',
                ['lender' => 'Lender2', 'facet_name' => 'Facet2', 'source_id' => null, 'facet_type' => 'type2', 'loan_type' => 'personal', 'applicant_type' => 'individual', 'x-amz-bedrock-kb-chunk-id' => null],
                0.7
            ),
        ]);

        $bedrockClient = createBedrockAgentClient([$queryResponse]);
        $queries = collect(['test query']);
        $result = new RetrieveQueries($bedrockClient)->__invoke($queries, KnowledgeBase::LenderFacets, ApplicationType::ConsumerAsset);

        expect($result)->toHaveCount(1);
    });

    it('works with single query', function () {
        $queryResponse = createRetrieveResponse([
            createRetrievalResult(
                'Single query result',
                ['lender' => 'Lender1', 'facet_name' => 'Facet1', 'source_id' => 1.0, 'facet_type' => 'type1', 'loan_type' => 'car', 'applicant_type' => 'individual', 'x-amz-bedrock-kb-chunk-id' => 'abc123'],
                0.8
            ),
        ]);

        $bedrockClient = createBedrockAgentClient([$queryResponse]);
        $queries = collect(['single query']);
        $result = new RetrieveQueries($bedrockClient)->__invoke($queries, KnowledgeBase::LenderFacets, ApplicationType::ConsumerAsset);

        expect($result)
            ->toHaveCount(1)
            ->and($result->first()->text)->toBe('Single query result');
    });
});
