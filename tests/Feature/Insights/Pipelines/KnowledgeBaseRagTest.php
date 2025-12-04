<?php

declare(strict_types=1);

use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Pipelines\KnowledgeBaseRag;
use App\Insights\Pipelines\KnowledgeBaseRagContext;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\MockHandler;
use Aws\Result;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

function createKnowledgeBaseRagBedrockClient(array $responses): BedrockRuntimeClient
{
    $handler = new MockHandler($responses);

    return new BedrockRuntimeClient([
        'version' => 'latest',
        'region' => 'ap-southeast-2',
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
        'handler' => $handler,
    ]);
};

function createKnowledgeBaseRagBedrockRuntimeClient(array $responses): BedrockRuntimeClient
{
    $handler = new MockHandler($responses);

    return new BedrockRuntimeClient([
        'version' => 'latest',
        'region' => 'ap-southeast-2',
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
        'handler' => $handler,
    ]);
}

function createMockBedrockAgentClient(array $responses): BedrockAgentRuntimeClient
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

function createKnowledgeBaseRagResponse(string $textContent, int $statusCode = 200, ?string $requestId = null): Result
{
    return new Result([
        'output' => [
            'message' => [
                'content' => [
                    [
                        'text' => $textContent,
                    ],
                ],
            ],
        ],
        'usage' => [
            'inputTokens' => 50,
            'outputTokens' => 100,
        ],
        'ResponseMetadata' => [
            'RequestId' => $requestId ?? 'test-request-id-'.uniqid(),
            'HTTPStatusCode' => $statusCode,
        ],
    ]);
};

function createMockDecomposeResponse(array $queries): Result
{
    $xml = "<generated_queries>\n<standalone_question>{$queries[0]}</standalone_question>\n";

    foreach (array_slice($queries, 1) as $query) {
        $xml .= "<query>{$query}</query>\n";
    }
    $xml .= '</generated_queries>';

    return new Result([
        'output' => [
            'message' => [
                'content' => [
                    ['text' => $xml],
                ],
            ],
        ],
        'usage' => [
            'inputTokens' => 50,
            'outputTokens' => 100,
        ],
        'ResponseMetadata' => [
            'RequestId' => 'test-request-id-'.uniqid(),
            'HTTPStatusCode' => 200,
        ],
    ]);
}

function createMockRetrieveResponse(array $results): Result
{
    return new Result([
        'retrievalResults' => $results,
        'ResponseMetadata' => [
            'RequestId' => 'test-request-id-'.uniqid(),
            'HTTPStatusCode' => 200,
        ],
    ]);
}

function createMockRetrievalResult(string $text, float $score = 0.8): array
{
    return [
        'content' => ['text' => $text],
        'metadata' => [
            'lender' => 'TestLender',
            'facet_name' => 'TestFacet',
            'source_id' => (float) rand(1, 1000),
            'facet_type' => 'test_type',
            'loan_type' => 'car',
            'applicant_type' => 'individual',
            'x-amz-bedrock-kb-chunk-id' => 'test-chunk-'.uniqid(),
        ],
        'score' => $score,
    ];
}

function createMockConverseResponse(string $content): Result
{
    return new Result([
        'output' => [
            'message' => [
                'content' => [
                    ['text' => $content],
                ],
            ],
        ],
        'usage' => [
            'inputTokens' => 150,
            'outputTokens' => 75,
        ],
        'ResponseMetadata' => [
            'RequestId' => 'test-request-id-'.uniqid(),
            'HTTPStatusCode' => 200,
        ],
    ]);
}

describe(KnowledgeBaseRag::class, function () {
    it('executes the full pipeline with all stages', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <standalone_question>Can a 20 year old apply for a car loan</standalone_question>
        <query>Can someone on Centrelink apply for a car loan</query>
        <query>Can a 20 year old apply for a car loan</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Car loans require proof of income and good credit score.'),
            createMockRetrievalResult('Most lenders require a minimum credit score of 600.'),
        ]);

        $converseResponse = createMockConverseResponse('Based on the retrieved documents, car loans typically require proof of income and a credit score of at least 600.');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
            $retrieveResponse,
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the car loan requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result)->toBeInstanceOf(KnowledgeBaseRagContext::class);
    });
});
