<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Http\Controllers\CreateInteractionMessageController;
use App\Models\Application\InsightsInteraction;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Aws\MockHandler;
use Aws\Result;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Feature::define(NodifiInsights::class, true);
});

describe(CreateInteractionMessageController::class, function () {
    it('authenticates the endpoint', function () {
        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        postJson(route('api.v2.insights.interactions.messages.store', [
            'interaction' => $interaction->id,
        ]))->assertUnauthorized();
    });

    it('creates an interaction message', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        mockBedrockRetrieveAndGenerateResponse('Sure, I can help you with that. Here are some lenders that offer motorcycle loans:');

        Str::createRandomStringsUsingSequence([
            '',
            'some_message_id',
            'some_text_part_id',
        ]);

        postJson(
            uri: route('api.v2.insights.interactions.messages.store', [
                'interaction' => $interaction->id,
            ]),
            data: [
                'content' => 'I want a loan for a motorcycle, please suggest some lenders.',
            ]
        )
            ->assertCreated()
            ->assertStreamedContent(createStreamedLlmResponseContent('Sure, I can help you with that. Here are some lenders that offer motorcycle loans:'));
    });
    it('saves the request and response to and from the llm', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        mockBedrockRetrieveAndGenerateResponse('Sure, I can help you with that. Here are some lenders that offer motorcycle loans:');

        Str::createRandomStringsUsingSequence([
            '',
            'some_message_id',
            'some_text_part_id',
        ]);

        postJson(
            uri: route('api.v2.insights.interactions.messages.store', [
                'interaction' => $interaction->id,
            ]),
            data: [
                'content' => 'I want a loan for a motorcycle, please suggest some lenders.',
            ]
        )
            ->assertCreated()
            ->assertStreamedContent(createStreamedLlmResponseContent('Sure, I can help you with that. Here are some lenders that offer motorcycle loans:'));

        expect($interaction->refresh())
            ->messages->get(0)->request->not->toBeNull()
            ->messages->get(1)->response->not->toBeNull();
    });
});

function mockBedrockRetrieveAndGenerateResponse(string $output): void
{
    $chunks = [
        [
            'output' => [
                'text' => $output,
            ],
            'citations' => [],
        ],
    ];

    $result = new Result([
        'stream' => $chunks,
        'retrievalResults' => [],
        'sessionId' => '01983aa6-acc2-7c12-92ac-984ca28a9dd5',
        'ResponseMetadata' => [
            'RequestId' => 'test-request-id-'.uniqid(),
            'HTTPStatusCode' => 200,
        ],
    ]);

    $mockHandler = new MockHandler([$result]);

    $bedrockAgentClient = new BedrockAgentRuntimeClient([
        'version' => 'latest',
        'region' => 'us-east-1',
        'handler' => $mockHandler,
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
    ]);

    app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentClient);
}

function createStreamedLlmResponseContent(string $response): string
{
    return <<<STREAMED
data: {"type":"start","messageId":"message_some_message_id"}

data: {"type":"text-start","id":"id_some_text_part_id"}

data: {"type":"text-delta","id":"id_some_text_part_id","delta":"{$response}"}

data: {"type":"text-end","id":"id_some_text_part_id"}

data: {"type":"finish"}

data: [DONE]


STREAMED;
}
