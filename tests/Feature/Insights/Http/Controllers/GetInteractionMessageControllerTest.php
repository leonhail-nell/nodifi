<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Enums\Role;
use App\Insights\Http\Controllers\GetInteractionMessageController;
use App\Models\Application\InsightsInteraction;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Feature::define(NodifiInsights::class, true);
});

describe(GetInteractionMessageController::class, function () {
    it('authenticates the endpoint', function () {
        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        getJson(route('api.v2.insights.interactions.show', [
            'interaction' => $interaction->id,
        ]))->assertUnauthorized();
    });

    it('gets an interaction with all messages', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->withUserMessage(content: 'How many lenders do you have?')
            ->withAssistantMessage(content: 'I have 10 lenders available.')
            ->create();

        getJson(
            uri: route('api.v2.insights.interactions.show', [
                'interaction' => $interaction->id,
            ]),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->has('pinned')
                ->has('title')
                ->has('numberOfRetrievalResults')
                ->where('insight', Insight::KnowledgeBase->value)
                ->where('llmModel', LlmModel::default())
                ->where('knowledgeBase', KnowledgeBase::default())
                ->where('systemRole', null)
                ->where('taskPrompt', null)
                ->where('temperature', null)
                ->where('applicationType', null)
                ->has('messages.0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('role', Role::User)
                    ->where('content', 'How many lenders do you have?')
                    ->has('createdAt')
                    ->has('metadata')
                    ->has('retrievalResults')
                    ->has('queryDecomposition')
                    ->has('scratchpadContent')
                )
                ->has('messages.1', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('role', Role::Assistant)
                    ->where('content', 'I have 10 lenders available.')
                    ->has('createdAt')
                    ->has('metadata')
                    ->has('retrievalResults')
                    ->has('queryDecomposition')
                    ->has('scratchpadContent')
                ));
    });
});
