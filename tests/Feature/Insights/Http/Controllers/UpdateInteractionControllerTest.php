<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Http\Controllers\UpdateInteractionController;
use App\Models\Application\InsightsInteraction;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Feature::define(NodifiInsights::class, true);
});

describe(UpdateInteractionController::class, function () {
    it('authenticates the endpoint', function () {
        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        patchJson(route('api.v2.insights.interactions.update', [
            'interaction' => $interaction->id,
        ]), [
            'pinned' => true,
        ])->assertUnauthorized();
    });

    it('updates interaction pinned status', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create(['pinned' => false, 'title' => null]);

        patchJson(
            uri: route('api.v2.insights.interactions.update', [
                'interaction' => $interaction->id,
            ]),
            data: ['pinned' => true],
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('insight', Insight::KnowledgeBase->value)
                ->where('llmModel', LlmModel::default())
                ->where('knowledgeBase', KnowledgeBase::default())
                ->where('systemRole', null)
                ->where('taskPrompt', null)
                ->where('temperature', null)
                ->where('title', null)
                ->where('pinned', true)
                ->where('applicationType', null)
                ->has('messages')
            );

        expect($interaction->refresh()->pinned)->toBeTruthy();
    });

    it('updates interaction title', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create(['title' => 'Old Title']);

        $newTitle = 'Updated Title';

        patchJson(
            uri: route('api.v2.insights.interactions.update', [
                'interaction' => $interaction->id,
            ]),
            data: ['title' => $newTitle],
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('insight', Insight::KnowledgeBase->value)
                ->where('llmModel', LlmModel::default())
                ->where('knowledgeBase', KnowledgeBase::default())
                ->where('systemRole', null)
                ->where('taskPrompt', null)
                ->where('temperature', null)
                ->where('title', $newTitle)
                ->where('pinned', false)
                ->where('applicationType', null)
                ->has('messages')
            );

        expect($interaction->refresh()->title)->toBe($newTitle);
    });

    it('updates interaction title to null', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create(['title' => 'Some Title']);

        patchJson(
            uri: route('api.v2.insights.interactions.update', [
                'interaction' => $interaction->id,
            ]),
            data: ['title' => null],
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('insight', Insight::KnowledgeBase->value)
                ->where('llmModel', LlmModel::default())
                ->where('knowledgeBase', KnowledgeBase::default())
                ->where('systemRole', null)
                ->where('taskPrompt', null)
                ->where('temperature', null)
                ->where('title', null)
                ->where('pinned', false)
                ->where('applicationType', null)
                ->has('messages')
            );

        expect($interaction->refresh()->title)->toBeNull();
    });

    it('updates both pinned status and title', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create([
                'pinned' => false,
                'title' => 'Old Title',
            ]);

        $newTitle = 'New Title';

        patchJson(
            uri: route('api.v2.insights.interactions.update', [
                'interaction' => $interaction->id,
            ]),
            data: [
                'pinned' => true,
                'title' => $newTitle,
            ],
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('insight', Insight::KnowledgeBase->value)
                ->where('llmModel', LlmModel::default())
                ->where('knowledgeBase', KnowledgeBase::default())
                ->where('systemRole', null)
                ->where('taskPrompt', null)
                ->where('temperature', null)
                ->where('title', $newTitle)
                ->where('pinned', true)
                ->where('applicationType', null)
                ->has('messages')
            );

        expect($interaction->refresh()->pinned)->toBeTruthy();
        expect($interaction->title)->toBe($newTitle);
    });
});
