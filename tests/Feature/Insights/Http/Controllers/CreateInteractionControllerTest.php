<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Http\Controllers\CreateInteractionController;
use App\Nodifi\BrokerBible\Enums\ApplicationType;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Feature::define(NodifiInsights::class, true);
});

describe(CreateInteractionController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.insights.interactions.store'))->assertUnauthorized();
    });

    it('creates an interaction with the defaults', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            uri: route('api.v2.insights.interactions.store'),
            data: [
                'insight' => Insight::KnowledgeBase,
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('insight', Insight::KnowledgeBase->value)
                ->where('llmModel', LlmModel::default())
                ->where('knowledgeBase', KnowledgeBase::default())
                ->where('messages', [])
                ->has('taskPrompt')
                ->has('systemRole')
                ->has('temperature')
                ->has('title')
                ->has('pinned')
                ->has('applicationType', null)
            );
    });

    it('creates an interaction with a specific model and knowledge base', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            uri: route('api.v2.insights.interactions.store'),
            data: [
                'insight' => Insight::KnowledgeBase,
                'llmModel' => LlmModel::ClaudeSonnet4,
                'knowledgeBase' => KnowledgeBase::LenderFacets,
                'applicationType' => ApplicationType::NoDoc->value,
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('insight', Insight::KnowledgeBase->value)
                ->where('llmModel', LlmModel::ClaudeSonnet4)
                ->where('knowledgeBase', KnowledgeBase::LenderFacets)
                ->where('messages', [])
                ->where('applicationType', ApplicationType::NoDoc->value)
                ->has('taskPrompt')
                ->has('systemRole')
                ->has('temperature')
                ->has('title')
                ->has('pinned')
            );
    });
});
