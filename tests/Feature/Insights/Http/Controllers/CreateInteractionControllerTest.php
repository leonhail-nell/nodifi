<?php

declare(strict_types=1);

use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Http\Controllers\CreateInteractionController;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(CreateInteractionController::class, function () {
    it('authenticates the endpoint', function () {
        postJson(route('api.v2.insights.interactions.store'))->assertUnauthorized();
    });

    it('creates an interaction with the defaults', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            uri: route('api.v2.insights.interactions.store'),
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('llmModel', LlmModel::default())
                ->where('knowledgeBase', KnowledgeBase::default())
                ->where('messages', [])
            );
    });

    it('creates an interaction with a specific model and knowledge base', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(
            uri: route('api.v2.insights.interactions.store'),
            data: [
                'llmModel' => LlmModel::ClaudeSonnet4,
                'knowledgeBase' => KnowledgeBase::LenderFacets,
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('llmModel', LlmModel::ClaudeSonnet4)
                ->where('knowledgeBase', KnowledgeBase::LenderFacets)
                ->where('messages', [])
            );
    });
});
