<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Http\Controllers\CreateInteractionMessageRetrieveAndConverseController;
use App\Models\Application\InsightsInteraction;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Aws\BedrockRuntime\BedrockRuntimeClient;
use Aws\MockHandler;
use Aws\Result;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Feature::define(NodifiInsights::class, true);

    Str::createRandomStringsNormally();
});

describe(CreateInteractionMessageRetrieveAndConverseController::class, function () {
    it('authenticates the endpoint', function () {
        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        postJson(route('api.v2.insights.interactions.messages.retrieve-and-converse', [
            'interaction' => $interaction->id,
        ]))->assertUnauthorized();
    });

    it('creates an interaction message using retrieve and converse', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        mockBedrockRetrieveAndConverseResponse('Based on the retrieved documents, here are some motorcycle loan options.');

        Str::createRandomStringsUsingSequence([
            '',
            'some_text_part_id',
        ]);

        $res = postJson(
            uri: route('api.v2.insights.interactions.messages.retrieve-and-converse', [
                'interaction' => $interaction->id,
            ]),
            data: [
                'content' => 'I want a loan for a motorcycle, please suggest some lenders.',
            ]
        );

        $id = Str::betweenFirst($res->streamedContent(), '"messageId":"', '"');

        $res
            ->assertCreated()
            ->assertStreamedContent(createStreamResponseContent('Based on the retrieved documents, here are some motorcycle loan options.', $id));

        expect($interaction->refresh())
            ->messages->toHaveCount(2)
            ->messages->get(0)->content->toBe('I want a loan for a motorcycle, please suggest some lenders.')
            ->messages->get(1)->content->toBe('Based on the retrieved documents, here are some motorcycle loan options.');
    });

    it('saves the request and response to and from the llm', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        mockBedrockRetrieveAndConverseResponse('Based on the retrieved documents, here are some motorcycle loan options.');

        Str::createRandomStringsUsingSequence([
            '',
            'some_text_part_id',
        ]);

        $res = postJson(
            uri: route('api.v2.insights.interactions.messages.retrieve-and-converse', [
                'interaction' => $interaction->id,
            ]),
            data: [
                'content' => 'I want a loan for a motorcycle, please suggest some lenders.',
            ]
        );

        $id = Str::betweenFirst($res->streamedContent(), '"messageId":"', '"');

        $res
            ->assertCreated()
            ->assertStreamedContent(createStreamResponseContent('Based on the retrieved documents, here are some motorcycle loan options.', $id));

        expect($interaction->refresh())
            ->messages->get(0)->request->not->toBeNull()
            ->messages->get(1)->response->not->toBeNull();

        Str::createRandomStringsNormally();
    });
});

function mockBedrockRetrieveAndConverseResponse(string $output): void
{
    // Mock the retrieve results for BedrockAgentRuntimeClient
    $retrieveResults = [
        'retrievalResults' => [
            [
                'content' => [
                    'text' => 'Some relevant document content about motorcycle loans',
                ],
                'metadata' => [
                    'lender' => 'TestBank',
                    'facet_name' => 'Motorcycle Loans',
                    'source_id' => 123.0,
                    'facet_type' => 'loan_product',
                    'loan_type' => 'motorcycle',
                    'applicant_type' => 'individual',
                ],
                'score' => 0.95,
            ],
        ],
        'ResponseMetadata' => [
            'RequestId' => 'test-retrieve-request-id-'.uniqid(),
            'HTTPStatusCode' => 200,
        ],
    ];

    $agentClientHandler = new MockHandler([new Result($retrieveResults)]);

    $bedrockAgentClient = new BedrockAgentRuntimeClient([
        'version' => 'latest',
        'region' => 'ap-southeast-2',
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
        'handler' => $agentClientHandler,
    ]);

    $chunks = [
        [
            'messageStart' => [
                'role' => 'assistant',
            ],
        ],
        [
            'contentBlockDelta' => [
                'delta' => [
                    'text' => $output,
                ],
            ],
        ],
        [
            'contentBlockStop' => [
                'contentBlockIndex' => 0,
            ],
        ],
        [
            'messageStop' => [
                'stopReason' => 'end_turn',
            ],
        ],
    ];

    $result = new Result([
        'stream' => $chunks,
        'ResponseMetadata' => [
            'RequestId' => 'test-request-id-'.uniqid(),
            'HTTPStatusCode' => 200,
        ],
    ]);

    $runtimeClientHandler = new MockHandler([$result]);

    $bedrockRuntimeClient = new BedrockRuntimeClient([
        'version' => 'latest',
        'region' => 'ap-southeast-2',
        'credentials' => [
            'key' => 'fake-key',
            'secret' => 'fake-secret',
        ],
        'handler' => $runtimeClientHandler,
    ]);

    app()->instance(BedrockAgentRuntimeClient::class, $bedrockAgentClient);
    app()->instance('aws.streaming-bedrock-runtime-client', $bedrockRuntimeClient);
}

function createStreamResponseContent(string $response, string $id): string
{
    return <<<STREAMED
data: {"type":"start","messageId":"{$id}"}

data: {"type":"text-start","id":"id_some_text_part_id"}

data: {"type":"text-delta","id":"id_some_text_part_id","delta":"{$response}"}

data: {"type":"text-end","id":"id_some_text_part_id"}

data: {"type":"finish"}

data: [DONE]


STREAMED;
}
