<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Enums\Role;
use App\Insights\Http\Controllers\CreateInteractionMessageController;
use App\Models\Application\InsightsInteraction;
use Aws\BedrockAgentRuntime\BedrockAgentRuntimeClient;
use Aws\MockHandler;
use Aws\Result;
use Illuminate\Testing\Fluent\AssertableJson;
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

        postJson(
            uri: route('api.v2.insights.interactions.messages.store', [
                'interaction' => $interaction->id,
            ]),
            data: [
                'content' => 'I want a loan for a motorcycle, please suggest some lenders.',
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('insight', Insight::KnowledgeBase->value)
                ->where('llmModel', LlmModel::default())
                ->where('knowledgeBase', KnowledgeBase::default())
                ->has('messages.0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('role', Role::User)
                    ->where('content', 'I want a loan for a motorcycle, please suggest some lenders.')
                    ->has('createdAt')
                )
                ->has('messages.1', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('role', Role::Assistant)
                    ->where('content', 'Sure, I can help you with that. Here are some lenders that offer motorcycle loans:')
                    ->has('createdAt')
                ));
    });
    it('saves the request and response to and from the llm', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        mockBedrockRetrieveAndGenerateResponse('Sure, I can help you with that. Here are some lenders that offer motorcycle loans:');

        postJson(
            uri: route('api.v2.insights.interactions.messages.store', [
                'interaction' => $interaction->id,
            ]),
            data: [
                'content' => 'I want a loan for a motorcycle, please suggest some lenders.',
            ]
        );

        expect($interaction->refresh())
            ->messages->get(0)->request->not->toBeNull()
            ->messages->get(1)->response->not->toBeNull();
    });
});

function mockBedrockRetrieveAndGenerateResponse(string $output): void
{
    $result = new Result([
        'output' => [
            'text' => $output,
        ],
        'citations' => [],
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
