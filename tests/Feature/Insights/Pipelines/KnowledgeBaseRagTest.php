<?php

declare(strict_types=1);

use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Enums\TraceStepType;
use App\Insights\Pipelines\KnowledgeBaseRag;
use App\Insights\Pipelines\KnowledgeBaseRagContext;
use App\Models\Evaluations\EvaluationRun;
use App\Models\Evaluations\TraceRun;
use App\Models\Evaluations\Turn;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Aws\BedrockAgentRuntime\Exception\BedrockAgentRuntimeException;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\BedrockRuntime\Exception\BedrockRuntimeException;
use Aws\CommandInterface;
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

function createKnowledgeBaseRagResponse(string $textContent, int $statusCode = 200, ?string $requestId = null, int $inputTokens = 50, int $outputTokens = 100): Result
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
            'inputTokens' => $inputTokens,
            'outputTokens' => $outputTokens,
        ],
        'ResponseMetadata' => [
            'RequestId' => $requestId ?? 'test-request-id-'.uniqid(),
            'HTTPStatusCode' => $statusCode,
        ],
    ]);
};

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

function createMockConverseResponse(string $content, int $inputTokens = 150, int $outputTokens = 75): Result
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
            'inputTokens' => $inputTokens,
            'outputTokens' => $outputTokens,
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

    it('throws exception when knowledge base is null', function () {
        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse('<generated_queries><query>test</query></generated_queries>'),
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: null,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        app(KnowledgeBaseRag::class)->__invoke($context);
    })->throws(InvalidArgumentException::class, 'Knowledge base is required for retrieval');

    it('throws exception when application type is null', function () {
        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse('<generated_queries><query>test</query></generated_queries>'),
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: null,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        app(KnowledgeBaseRag::class)->__invoke($context);
    })->throws(InvalidArgumentException::class, 'Application type is required for retrieval');

    it('handles ConsumerAsset application type', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>consumer asset query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Consumer asset finance information'),
        ]);

        $converseResponse = createMockConverseResponse('Consumer asset response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are consumer asset requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result)->toBeInstanceOf(KnowledgeBaseRagContext::class);
    });

    it('uses fallback when LLM returns empty response', function () {
        $emptyResponse = '';

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($emptyResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result)->toBeInstanceOf(KnowledgeBaseRagContext::class)
            ->and($result->decomposedQueries)->toBe(['What are the requirements?']);
    });

    it('uses fallback when LLM returns malformed XML', function () {
        $malformedResponse = '<generated_queries><query>incomplete';

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($malformedResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result)->toBeInstanceOf(KnowledgeBaseRagContext::class)
            ->and($result->decomposedQueries)->toBe(['What are the requirements?']);
    });

    it('uses fallback when XML contains empty query tags', function () {
        $noQueriesResponse = <<<'XML'
        <generated_queries>
        <query></query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($noQueriesResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result)->toBeInstanceOf(KnowledgeBaseRagContext::class)
            ->and($result->decomposedQueries)->toBe(['What are the requirements?']);
    });

    it('successfully decomposes valid XML with multiple queries', function () {
        $validResponse = <<<'XML'
        <generated_queries>
        <standalone_question>What are loan requirements</standalone_question>
        <query>income requirements</query>
        <query>credit score requirements</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($validResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
            $retrieveResponse,
            $retrieveResponse,
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result)->toBeInstanceOf(KnowledgeBaseRagContext::class)
            ->and($result->decomposedQueries)->toHaveCount(4)
            ->and($result->decomposedQueries)->toContain('What are the requirements?')
            ->and($result->decomposedQueries)->toContain('What are loan requirements')
            ->and($result->decomposedQueries)->toContain('income requirements')
            ->and($result->decomposedQueries)->toContain('credit score requirements');
    });

    it('extracts both scratchpad and response from XML tags', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponseText = <<<'TEXT'
            <scratchpad>
            Analyzing the requirements...
            </scratchpad>
            <response>
            Based on the information, you need proof of income.
            </response>
            TEXT;

        $converseResponse = createMockConverseResponse($converseResponseText);

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result->scratchpadContent)->toBe('Analyzing the requirements...')
            ->and($result->response)->toBe('Based on the information, you need proof of income.');
    });

    it('handles response without scratchpad tag', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponseText = <<<'TEXT'
            <response>Based on the information, you need proof of income.</response>
            TEXT;

        $converseResponse = createMockConverseResponse($converseResponseText);

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result->scratchpadContent)->toBe('')
            ->and($result->response)->toBe('Based on the information, you need proof of income.');
    });

    it('handles response without XML tags', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponseText = 'Plain text response without XML tags';

        $converseResponse = createMockConverseResponse($converseResponseText);

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result->scratchpadContent)->toBe('')
            ->and($result->response)->toBe('');
    });

    it('tracks token usage correctly', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('<response>Test</response>');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result->decomposeQueryInputTokens)->toBe(50)
            ->and($result->decomposeQueryOutputTokens)->toBe(100)
            ->and($result->llmInputTokens)->toBe(150)
            ->and($result->llmOutputTokens)->toBe(75);
    });

    it('propagates error from decomposition stage', function () {
        $mockCommand = mock(CommandInterface::class);
        $exception = new BedrockRuntimeException('Decomposition failed', $mockCommand);

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([$exception]);
        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        app(KnowledgeBaseRag::class)->__invoke($context);
    })->throws(BedrockRuntimeException::class);

    it('handles partial retrieval failures gracefully', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <standalone_question>test standalone question</standalone_question>
        <query>test query</query>
        </generated_queries>
        XML;

        $mockCommand = mock(CommandInterface::class);
        $exception = new BedrockAgentRuntimeException('Retrieval failed', $mockCommand);

        $converseResponse = createMockConverseResponse('<response>Test response</response>');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        // First retrieval succeeds, second and third fail
        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            createMockRetrieveResponse([createMockRetrievalResult('Test result')]),
            $exception,
            $exception,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        // Pipeline should complete successfully with the partial results
        expect($result)->toBeInstanceOf(KnowledgeBaseRagContext::class)
            ->and($result->retrievalResults)->toHaveCount(1);
    });

    it('propagates error from converse stage', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $mockCommand = mock(CommandInterface::class);
        $exception = new BedrockRuntimeException('Converse failed', $mockCommand);

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $exception,
        ]);
        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([$retrieveResponse]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        app(KnowledgeBaseRag::class)->__invoke($context);
    })->throws(BedrockRuntimeException::class);

    it('tracks decomposition token usage correctly', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse, inputTokens: 25, outputTokens: 50),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result->decomposeQueryInputTokens)->toBe(25)
            ->and($result->decomposeQueryOutputTokens)->toBe(50);
    });

    it('tracks LLM generation token usage correctly', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response', inputTokens: 200, outputTokens: 100);

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result->llmInputTokens)->toBe(200)
            ->and($result->llmOutputTokens)->toBe(100);
    });

    it('accumulates total tokens through full pipeline', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response', inputTokens: 300, outputTokens: 150);

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse, inputTokens: 75, outputTokens: 125),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result->decomposeQueryInputTokens)->toBe(75)
            ->and($result->decomposeQueryOutputTokens)->toBe(125)
            ->and($result->llmInputTokens)->toBe(300)
            ->and($result->llmOutputTokens)->toBe(150)
            ->and($result->decomposeQueryInputTokens + $result->llmInputTokens)->toBeGreaterThan(0)
            ->and($result->decomposeQueryOutputTokens + $result->llmOutputTokens)->toBeGreaterThan(0);
    });

    it('preserves decomposition tokens after retrieval stage', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query 1</query>
        <query>test query 2</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse, inputTokens: 40, outputTokens: 80),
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
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $result = app(KnowledgeBaseRag::class)->__invoke($context);

        expect($result->decomposeQueryInputTokens)->toBe(40)
            ->and($result->decomposeQueryOutputTokens)->toBe(80);
    });

    it('creates TraceRun record for UserQuery step', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        app(KnowledgeBaseRag::class)->__invoke($context);

        expect(TraceRun::userQuery()->exists())->toBeTrue();
    });

    it('sets correct step_type for all pipeline steps', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        $countBefore = TraceRun::count();

        app(KnowledgeBaseRag::class)->__invoke($context);

        // Should create 4 trace records: UserQuery, QueryDecomposition, Retrieval, LlmGeneration
        expect(TraceRun::count())->toBe($countBefore + 4);

        // Verify UserQuery step
        $userQueryTrace = TraceRun::userQuery()->latest()->first();
        expect($userQueryTrace)->not->toBeNull()
            ->and($userQueryTrace->step_type)->toBe(TraceStepType::UserQuery);

        // Verify QueryDecomposition step
        $queryDecompositionTrace = TraceRun::queryDecomposition()->latest()->first();
        expect($queryDecompositionTrace)->not->toBeNull()
            ->and($queryDecompositionTrace->step_type)->toBe(TraceStepType::QueryDecomposition);

        // Verify Retrieval step
        $retrievalTrace = TraceRun::retrieval()->latest()->first();
        expect($retrievalTrace)->not->toBeNull()
            ->and($retrievalTrace->step_type)->toBe(TraceStepType::Retrieval);

        // Verify LlmGeneration step
        $llmGenerationTrace = TraceRun::llmGeneration()->latest()->first();
        expect($llmGenerationTrace)->not->toBeNull()
            ->and($llmGenerationTrace->step_type)->toBe(TraceStepType::LlmGeneration);
    });

    it('correctly serializes input_data', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        app(KnowledgeBaseRag::class)->__invoke($context);

        $traceRun = TraceRun::userQuery()->latest()->first();
        $inputData = $traceRun->asUserQueryInput();

        expect($inputData->userQuery)->toBe('What are the requirements?')
            ->and($inputData->conversationHistory)->toBeNull();
    });

    it('populates timestamps correctly', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        app(KnowledgeBaseRag::class)->__invoke($context);

        $traceRun = TraceRun::userQuery()->latest()->first();

        expect($traceRun->started_at)->not->toBeNull()
            ->and($traceRun->finished_at)->not->toBeNull()
            ->and($traceRun->finished_at->timestamp)->toBeGreaterThanOrEqual($traceRun->started_at->timestamp);
    });

    it('creates separate records for multiple executions', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $countBefore = TraceRun::userQuery()->count();

        $context1 = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        app(KnowledgeBaseRag::class)->__invoke($context1);

        $context2 = new KnowledgeBaseRagContext(
            userQuery: 'What are the car loan requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        app(KnowledgeBaseRag::class)->__invoke($context2);

        $countAfter = TraceRun::userQuery()->count();

        expect($countAfter)->toBe($countBefore + 2);
    });

    it('stores trace IDs when provided', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $evaluationRun = EvaluationRun::factory()->create();
        $turn = Turn::factory()->create();

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
            evaluationRunId: $evaluationRun->id,
            turnId: $turn->id,
        );

        app(KnowledgeBaseRag::class)->__invoke($context);

        $traceRun = TraceRun::userQuery()->latest()->first();

        expect($traceRun->evaluation_run_id)->toBe($evaluationRun->id)
            ->and($traceRun->turn_id)->toBe($turn->id);
    });

    it('sets output_data to null for UserQuery step', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <query>test query</query>
        </generated_queries>
        XML;

        $retrieveResponse = createMockRetrieveResponse([
            createMockRetrievalResult('Test result'),
        ]);

        $converseResponse = createMockConverseResponse('Test response');

        $bedrockRuntimeClient = createKnowledgeBaseRagBedrockClient([
            createKnowledgeBaseRagResponse($structuredResponse),
            $converseResponse,
        ]);

        $bedrockAgentRuntimeClient = createMockBedrockAgentClient([
            $retrieveResponse,
        ]);

        app()->instance(BedrockRuntimeClient::class, $bedrockRuntimeClient);
        app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentRuntimeClient);

        $context = new KnowledgeBaseRagContext(
            userQuery: 'What are the requirements?',
            knowledgeBase: KnowledgeBase::LenderFacets,
            applicationType: ApplicationType::ConsumerAsset,
            llmModel: LlmModel::ClaudeSonnet4,
        );

        app(KnowledgeBaseRag::class)->__invoke($context);

        $traceRun = TraceRun::userQuery()->latest()->first();

        expect($traceRun->output_data)->toBeNull();
    });
});
