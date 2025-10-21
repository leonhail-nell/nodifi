<?php

declare(strict_types=1);

use App\Insights\Actions\DecomposeQuery;
use App\Insights\Enums\Role;
use App\Models\Application\InsightsInteraction;
use App\Models\Application\InsightsInteractionMessage;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\MockHandler;
use Aws\Result;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

function createBedrockClient(array $responses): BedrockRuntimeClient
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

function createBedrockResponse(string $textContent, int $statusCode = 200, ?string $requestId = null): Result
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

describe(DecomposeQuery::class, function () {
    it('successfully decomposes a complex query into multiple sub-queries', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <standalone_question>Can a 20 year old apply for a car loan</standalone_question>
        <query>Can someone on Centrelink apply for a car loan</query>
        <query>Can a 20 year old apply for a car loan</query>
        </generated_queries>
        XML;

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        $bedrockClient = createBedrockClient([
            createBedrockResponse($structuredResponse),
        ]);

        $result = new DecomposeQuery($bedrockClient)->__invoke('Can a 20 year old on Centrelink apply for a car loan?', $interaction);

        expect($result)
            ->toHaveCount(3)
            ->and($result->first())->toBe('Can a 20 year old on Centrelink apply for a car loan?')
            ->and($result->get(1))->toBe('Can a 20 year old apply for a car loan')
            ->and($result->last())->toBe('Can someone on Centrelink apply for a car loan');
    });

    it('returns single query for simple queries', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <standalone_question>What are the car loan requirements</standalone_question>
        <query>What are the car loan requirements</query>
        </generated_queries>
        XML;

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        $bedrockClient = createBedrockClient([
            createBedrockResponse($structuredResponse),
        ]);

        $result = new DecomposeQuery($bedrockClient)->__invoke('What are the car loan requirements?', $interaction);

        expect($result)
            ->toHaveCount(2)
            ->and($result->first())->toBe('What are the car loan requirements?')
            ->and($result->get(1))->toBe('What are the car loan requirements');
    });

    it('falls back to original query when response is empty', function () {
        $bedrockClient = createBedrockClient([
            createBedrockResponse(''),
        ]);

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        $result = new DecomposeQuery($bedrockClient)->__invoke('fallback test query', $interaction);

        expect($result)
            ->toHaveCount(1)
            ->and($result->first())->toBe('fallback test query');
    });

    it('falls back to original query when XML parsing fails', function () {
        $bedrockClient = createBedrockClient([
            createBedrockResponse('Invalid XML without generated_query tags'),
        ]);

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        $result = new DecomposeQuery($bedrockClient)->__invoke('invalid XML test', $interaction);

        expect($result)
            ->toHaveCount(1)
            ->and($result->first())->toBe('invalid XML test');
    });

    it('handles multiline queries in XML format', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <standalone_question>Multiline test query</standalone_question>
        <query>First query with
        multiple lines</query>
        <query>Second query</query>
        </generated_queries>
        XML;

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        $bedrockClient = createBedrockClient([
            createBedrockResponse($structuredResponse),
        ]);

        $result = new DecomposeQuery($bedrockClient)->__invoke('multiline test query - complex user query', $interaction);

        expect($result)
            ->toHaveCount(4)
            ->and($result->first())->toBe('multiline test query - complex user query')
            ->and($result->get(1))->toBe('Multiline test query')
            ->and($result->get(2))->toBe("First query with\nmultiple lines")
            ->and($result->last())->toBe('Second query');
    });

    it('handles Bedrock API exceptions gracefully', function () {
        $bedrockClient = createBedrockClient([
            new \Exception('Bedrock API error'),
        ]);

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        $action = new DecomposeQuery($bedrockClient);
        $result = $action->__invoke('exception test query', $interaction);

        expect($result)
            ->toHaveCount(1)
            ->and($result->first())->toBe('exception test query');
    });

    it('filters out empty queries after trimming', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <standalone_question>Valid query</standalone_question>
        <query>Valid query 1</query>
        <query>   </query>
        <query></query>
        <query>Another valid query</query>
        </generated_queries>
        XML;

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        $bedrockClient = createBedrockClient([
            createBedrockResponse($structuredResponse),
        ]);

        $result = new DecomposeQuery($bedrockClient)->__invoke('test with empty queries', $interaction);

        expect($result)
            ->toHaveCount(4)
            ->and($result->first())->toBe('test with empty queries')
            ->and($result->get(1))->toBe('Valid query')
            ->and($result->get(2))->toBe('Valid query 1')
            ->and($result->last())->toBe('Another valid query');
    });

    it('creates a system message and excludes it from messages relationship', function () {
        $structuredResponse = <<<'XML'
        <generated_queries>
        <standalone_question>Test query</standalone_question>
        <query>Test query</query>
        </generated_queries>
        XML;

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        $bedrockClient = createBedrockClient([
            createBedrockResponse($structuredResponse),
        ]);

        new DecomposeQuery($bedrockClient)->__invoke('test query', $interaction);

        $systemMessage = InsightsInteractionMessage::where('interaction_id', $interaction->id)
            ->where('role', Role::System->value)
            ->first();

        expect($systemMessage)->not->toBeNull()
            ->and($systemMessage->role->value)->toBe('System')
            ->and($systemMessage->input_token_count)->toBe(50)
            ->and($systemMessage->output_token_count)->toBe(100);

        expect($interaction->conversation_messages->count())->toBe(0);
    });
});
