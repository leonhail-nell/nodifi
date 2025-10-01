<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Http\Controllers\CreateInteractionMessageRetrieveAndConverseController;
use App\Models\Application\InsightsInteraction;
use Illuminate\Support\Str;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;
use function Tests\Helpers\createStreamedResponse;
use function Tests\Helpers\mockBedrockRetrieveAndConverseResponse;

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
            ->assertStreamedContent(createStreamedResponse('Based on the retrieved documents, here are some motorcycle loan options.', $id, $interaction->id));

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
            ->assertStreamedContent(createStreamedResponse('Based on the retrieved documents, here are some motorcycle loan options.', $id, $interaction->id));

        expect($interaction->refresh())
            ->messages->get(0)->request->not->toBeNull()
            ->messages->get(1)->response->not->toBeNull();

        Str::createRandomStringsNormally();
    });

    it('tracks input and output token counts on assistant messages', function () {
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
            ->assertStreamedContent(createStreamedResponse('Based on the retrieved documents, here are some motorcycle loan options.', $id, $interaction->id));

        expect($interaction->refresh())
            ->messages->toHaveCount(2)
            ->messages->get(0)->input_token_count->toBeNull()
            ->messages->get(0)->output_token_count->toBeNull()
            ->messages->get(1)->input_token_count->toBe(150)
            ->messages->get(1)->output_token_count->toBe(75);
    });
});
