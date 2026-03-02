<?php

declare(strict_types=1);

use App\Insights\Http\Controllers\KnowledgeBaseChatController;
use App\Models\Application\InsightsInteraction;
use App\User;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;
use function Tests\Helpers\createStreamedResponse;
use function Tests\Helpers\mockBedrockRetrieveAndConverseResponse;

uses(TenantedTestCase::class);

beforeEach(function () {
    Str::createRandomStringsNormally();
});

describe(KnowledgeBaseChatController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.insights.interactions.knowledge-base.chat'))->assertUnauthorized();
    });

    it('creates a new interaction and message when no interactionId is provided', function () {
        Passport::actingAs($this->resolveActor('user'));

        mockBedrockRetrieveAndConverseResponse('Based on the retrieved documents, here are some motorcycle loan options.');

        Str::createRandomStringsUsingSequence([
            '',                // Session::generateSessionId() in Illuminate\Session\Store
            '',                // Validator::__construct() generating a unique validation ID
            'some_text_part_id', // StreamAwsBedrockConverse::__invoke() generating $textId
        ]);

        $res = postJson(
            uri: route('api.v2.insights.interactions.knowledge-base.chat'),
            data: [
                'content' => 'I want a loan for a motorcycle, please suggest some lenders.',
                'systemRole' => 'You are a helpful financial advisor.',
                'taskPrompt' => 'Help users find suitable loan options.',
            ]
        );

        $id = Str::betweenFirst($res->streamedContent(), '"messageId":"', '"');
        $interactionId = Str::betweenFirst($res->streamedContent(), '"interactionId":"', '"');

        $res
            ->assertCreated()
            ->assertStreamedContent(createStreamedResponse('Based on the retrieved documents, here are some motorcycle loan options.', $id, $interactionId));

        $interaction = InsightsInteraction::where('id', $interactionId)->first();

        expect($interaction)
            ->not->toBeNull()
            ->system_role->toBe('You are a helpful financial advisor.')
            ->task_prompt->toBe('Help users find suitable loan options.');

        expect($interaction->messages)
            ->toHaveCount(2)
            ->get(0)->content->toBe('I want a loan for a motorcycle, please suggest some lenders.')
            ->get(1)->content->toBe('Based on the retrieved documents, here are some motorcycle loan options.');
    });

    it('uses existing interaction when interactionId is provided', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        $interaction = InsightsInteraction::factory()
            ->withUser($user)
            ->create();

        mockBedrockRetrieveAndConverseResponse('Based on the retrieved documents, here are some motorcycle loan options.');

        Str::createRandomStringsUsingSequence([
            '',                  // Session::generateSessionId() in Illuminate\Session\Store
            '',                  // Validator::__construct() generating a unique validation ID
            'some_text_part_id', // StreamAwsBedrockConverse::__invoke() generating $textId
        ]);

        $res = postJson(
            uri: route('api.v2.insights.interactions.knowledge-base.chat'),
            data: [
                'content' => 'I want a loan for a motorcycle, please suggest some lenders.',
                'interactionId' => $interaction->id,
            ]
        );

        $res->assertCreated();

        $id = Str::betweenFirst($res->streamedContent(), '"messageId":"', '"');

        $res->assertStreamedContent(createStreamedResponse('Based on the retrieved documents, here are some motorcycle loan options.', $id, $interaction->id));

        expect($interaction->refresh())
            ->messages->toHaveCount(2)
            ->messages->get(0)->content->toBe('I want a loan for a motorcycle, please suggest some lenders.')
            ->messages->get(1)->content->toBe('Based on the retrieved documents, here are some motorcycle loan options.');
    });

    it('saves the request and response to and from the llm', function () {
        Passport::actingAs($this->resolveActor('user'));

        mockBedrockRetrieveAndConverseResponse('Based on the retrieved documents, here are some motorcycle loan options.');

        Str::createRandomStringsUsingSequence([
            '',                  // Session::generateSessionId() in Illuminate\Session\Store
            '',                  // Validator::__construct() generating a unique validation ID
            'some_text_part_id', // StreamAwsBedrockConverse::__invoke() generating $textId
        ]);

        $res = postJson(
            uri: route('api.v2.insights.interactions.knowledge-base.chat'),
            data: [
                'content' => 'I want a loan for a motorcycle, please suggest some lenders.',
                'systemRole' => 'You are a helpful financial advisor.',
            ]
        );

        $id = Str::betweenFirst($res->streamedContent(), '"messageId":"', '"');
        $interactionId = Str::betweenFirst($res->streamedContent(), '"interactionId":"', '"');

        $res
            ->assertCreated()
            ->assertStreamedContent(createStreamedResponse('Based on the retrieved documents, here are some motorcycle loan options.', $id, $interactionId));

        $interaction = InsightsInteraction::where('id', $interactionId)->first();

        expect($interaction)
            ->messages->get(0)->request->not->toBeNull()
            ->messages->get(1)->response->not->toBeNull();
    });

    it('validates interactionId belongs to authenticated user', function () {
        Passport::actingAs($this->resolveActor('user'));

        $otherUser = User::factory()->active()->create();
        $interaction = InsightsInteraction::factory()
            ->for($otherUser, 'user')
            ->create();

        postJson(
            uri: route('api.v2.insights.interactions.knowledge-base.chat'),
            data: [
                'content' => 'Test message',
                'interactionId' => $interaction->id,
            ]
        )->assertUnprocessable();
    });

    it('tracks input and output token counts on assistant messages', function () {
        Passport::actingAs($this->resolveActor('user'));

        mockBedrockRetrieveAndConverseResponse('Based on the retrieved documents, here are some motorcycle loan options.');

        Str::createRandomStringsUsingSequence([
            '',                  // Session::generateSessionId() in Illuminate\Session\Store
            '',                  // Validator::__construct() generating a unique validation ID
            'some_text_part_id', // StreamAwsBedrockConverse::__invoke() generating $textId
        ]);

        $res = postJson(
            uri: route('api.v2.insights.interactions.knowledge-base.chat'),
            data: [
                'content' => 'I want a loan for a motorcycle, please suggest some lenders.',
            ]
        );

        $res->assertCreated();

        $interactionId = Str::betweenFirst($res->streamedContent(), '"interactionId":"', '"');
        $interaction = InsightsInteraction::where('id', $interactionId)->first();

        expect($interaction)
            ->messages->toHaveCount(2)
            ->messages->get(0)->input_token_count->toBeNull()
            ->messages->get(0)->output_token_count->toBeNull()
            ->messages->get(1)->input_token_count->toBe(150)
            ->messages->get(1)->output_token_count->toBe(75);
    });

    it('saves llm_input with prompt on user messages', function () {
        Passport::actingAs($this->resolveActor('user'));

        mockBedrockRetrieveAndConverseResponse('Based on the retrieved documents, here are some motorcycle loan options.');

        Str::createRandomStringsUsingSequence([
            '',                  // Session::generateSessionId() in Illuminate\Session\Store
            '',                  // Validator::__construct() generating a unique validation ID
            'some_text_part_id', // StreamAwsBedrockConverse::__invoke() generating $textId
        ]);

        $res = postJson(
            uri: route('api.v2.insights.interactions.knowledge-base.chat'),
            data: [
                'content' => 'I want a loan for a motorcycle, please suggest some lenders.',
                'systemRole' => 'You are a helpful financial advisor.',
                'taskPrompt' => 'Help users find suitable loan options.',
            ]
        );

        $res->assertCreated();

        $interactionId = Str::betweenFirst($res->streamedContent(), '"interactionId":"', '"');
        $interaction = InsightsInteraction::where('id', $interactionId)->first();

        $userMessage = $interaction->messages->get(0);

        $llmInput = view('prompts.initial-prompt', [
            'userInput' => 'I want a loan for a motorcycle, please suggest some lenders.',
            'contextData' => collect([]),
            'taskPrompt' => 'Help users find suitable loan options.',
        ])->render();

        expect($userMessage)
            ->content->toBe('I want a loan for a motorcycle, please suggest some lenders.')
            ->llm_input->toBe($llmInput);
    });

    it('saves llm_input and uses conversation prompt when previous messages exist', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        $interaction = InsightsInteraction::factory()
            ->withUser($user)
            ->create();

        $interaction->messages()->create([
            'role' => \App\Insights\Enums\Role::User,
            'content' => 'What are my options?',
            'llm_input' => 'Enhanced prompt: What are my options? [Context: Previous RAG results...]',
        ]);

        $interaction->messages()->create([
            'role' => \App\Insights\Enums\Role::Assistant,
            'content' => 'Here are some options for you.',
        ]);

        $this->travelTo(now()->addMinutes(5));

        mockBedrockRetrieveAndConverseResponse('Here are more specific motorcycle loan options.');

        Str::createRandomStringsUsingSequence([
            '',                  // Session::generateSessionId() in Illuminate\Session\Store
            '',                  // Validator::__construct() generating a unique validation ID
            'some_text_part_id', // StreamAwsBedrockConverse::__invoke() generating $textId
        ]);

        $res = postJson(
            uri: route('api.v2.insights.interactions.knowledge-base.chat'),
            data: [
                'content' => 'What about motorcycles specifically?',
                'interactionId' => $interaction->id,
            ]
        );

        $res->assertCreated();

        $llmInput = view('prompts.conversation-prompt', [
            'userInput' => 'What about motorcycles specifically?',
            'contextData' => collect(),
            'taskPrompt' => null,
        ])->render();

        $res->streamedContent();

        $latestUserMessage = $interaction->refresh()->messages()->latest()->first();

        expect($latestUserMessage)
            ->content->toBe('What about motorcycles specifically?')
            ->llm_input->toBe($llmInput);
    });
});
