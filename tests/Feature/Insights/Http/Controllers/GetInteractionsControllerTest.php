<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Data\Responses\InteractionData;
use App\Insights\Enums\Insight;
use App\Insights\Enums\KnowledgeBase;
use App\Insights\Enums\LlmModel;
use App\Insights\Http\Controllers\GetInteractionsController;
use App\Models\Application\InsightsInteraction;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Feature::define(NodifiInsights::class, true);
});

describe(GetInteractionsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.insights.interactions.index'))->assertUnauthorized();
    });

    it('returns empty array when no interactions exist', function () {
        Passport::actingAs($this->resolveActor('user'));

        getJson(route('api.v2.insights.interactions.index'))
            ->assertOk()
            ->assertJson([
                'data' => [],
                'meta' => [
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => 15,
                    'total' => 0,
                ],
            ]);
    });

    it('returns all interactions for the authenticated user ordered by created_at desc', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        $firstInteraction = InsightsInteraction::factory()
            ->create([
                'user_id' => $user->id,
                'created_at' => now()->subHours(2),
            ]);

        $secondInteraction = InsightsInteraction::factory()
            ->create([
                'user_id' => $user->id,
                'created_at' => now()->subHour(),
            ]);

        $thirdInteraction = InsightsInteraction::factory()
            ->create([
                'user_id' => $user->id,
                'created_at' => now(),
            ]);

        $otherUser = \App\User::factory()->create();
        InsightsInteraction::factory()
            ->create([
                'user_id' => $otherUser->id,
                'created_at' => now()->addHour(),
            ]);

        $response = getJson(route('api.v2.insights.interactions.index'))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => InteractionData::structure(),
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $responseData = $response->json('data');
        expect($responseData)->toHaveCount(3);
        expect($responseData[0]['id'])->toBe($thirdInteraction->id);
        expect($responseData[1]['id'])->toBe($secondInteraction->id);
        expect($responseData[2]['id'])->toBe($firstInteraction->id);
    });

    it('returns interactions with their messages', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        $interaction = InsightsInteraction::factory()
            ->withUserMessage(content: 'How many lenders do you have?')
            ->withAssistantMessage(content: 'I have 10 lenders available.')
            ->create(['user_id' => $user->id]);

        $response = getJson(route('api.v2.insights.interactions.index'))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => InteractionData::structure(),
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $responseData = $response->json('data');
        expect($responseData)->toHaveCount(1);
        expect($responseData[0]['id'])->toBe($interaction->id);
        expect($responseData[0]['messages'])->toHaveCount(2);
    });

    it('returns multiple interactions with their messages', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        $firstInteraction = InsightsInteraction::factory()
            ->withUserMessage(content: 'First interaction message')
            ->create([
                'user_id' => $user->id,
                'created_at' => now()->subHour(),
            ]);

        $secondInteraction = InsightsInteraction::factory()
            ->withUserMessage(content: 'Second interaction message')
            ->withAssistantMessage(content: 'Assistant response')
            ->create([
                'user_id' => $user->id,
                'created_at' => now(),
            ]);

        $response = getJson(route('api.v2.insights.interactions.index'))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => InteractionData::structure(),
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $responseData = $response->json('data');
        expect($responseData)->toHaveCount(2);
        expect($responseData[0]['id'])->toBe($secondInteraction->id);
        expect($responseData[0]['messages'])->toHaveCount(2);
        expect($responseData[1]['id'])->toBe($firstInteraction->id);
        expect($responseData[1]['messages'])->toHaveCount(1);
    });

    it('returns interactions with different insights, models and knowledge bases', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        $interaction = InsightsInteraction::factory()
            ->create([
                'user_id' => $user->id,
                'insight' => Insight::Quote,
                'llm_model' => LlmModel::ClaudeSonnet4,
                'knowledge_base' => KnowledgeBase::LenderFacets,
            ]);

        $response = getJson(route('api.v2.insights.interactions.index'))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => InteractionData::structure(),
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $responseData = $response->json('data');
        expect($responseData)->toHaveCount(1);
        expect($responseData[0]['id'])->toBe($interaction->id);
        expect($responseData[0]['messages'])->toBeArray()->toHaveCount(0);
    });

    it('only returns interactions for the authenticated user', function () {
        $user = $this->resolveActor('user');
        $otherUser = \App\User::factory()->create();

        Passport::actingAs($user);

        $userInteraction = InsightsInteraction::factory()
            ->create(['user_id' => $user->id]);

        InsightsInteraction::factory()
            ->create(['user_id' => $otherUser->id]);

        $response = getJson(route('api.v2.insights.interactions.index'))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => InteractionData::structure(),
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $responseData = $response->json('data');
        expect($responseData)->toHaveCount(1);
        expect($responseData[0]['id'])->toBe($userInteraction->id);
    });

    it('filters interactions by title when filter parameter is provided', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        $loanInteraction = InsightsInteraction::factory()
            ->create([
                'user_id' => $user->id,
                'title' => 'Personal Loan Application',
                'created_at' => now()->subHours(2),
            ]);

        $carInteraction = InsightsInteraction::factory()
            ->create([
                'user_id' => $user->id,
                'title' => 'Car Finance Inquiry',
                'created_at' => now()->subHour(),
            ]);

        $businessInteraction = InsightsInteraction::factory()
            ->create([
                'user_id' => $user->id,
                'title' => 'Business Loan Questions',
                'created_at' => now(),
            ]);

        $response = getJson(route('api.v2.insights.interactions.index', ['filter' => 'loan']))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => InteractionData::structure(),
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $responseData = $response->json('data');
        expect($responseData)->toHaveCount(2);
        $returnedIds = collect($responseData)->pluck('id')->toArray();
        expect($returnedIds)->toContain($loanInteraction->id);
        expect($returnedIds)->toContain($businessInteraction->id);
        expect($returnedIds)->not->toContain($carInteraction->id);
    });

    it('returns empty array when filter does not match any interactions', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        InsightsInteraction::factory()
            ->create([
                'user_id' => $user->id,
                'title' => 'Personal Loan Application',
            ]);

        InsightsInteraction::factory()
            ->create([
                'user_id' => $user->id,
                'title' => 'Car Finance Inquiry',
            ]);

        getJson(route('api.v2.insights.interactions.index', ['filter' => 'mortgage']))
            ->assertOk()
            ->assertJson([
                'data' => [],
            ]);
    });

    it('performs case-insensitive filtering on interaction titles', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        $interaction = InsightsInteraction::factory()
            ->create([
                'user_id' => $user->id,
                'title' => 'BUSINESS LOAN APPLICATION',
            ]);

        $response = getJson(route('api.v2.insights.interactions.index', ['filter' => 'business']))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => InteractionData::structure(),
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $responseData = $response->json('data');
        expect($responseData)->toHaveCount(1);
        expect($responseData[0]['id'])->toBe($interaction->id);
    });

    it('performs partial matching when filtering interaction titles', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        $personalLoanInteraction = InsightsInteraction::factory()
            ->create([
                'user_id' => $user->id,
                'title' => 'Personal Loan Application',
            ]);

        $response = getJson(route('api.v2.insights.interactions.index', ['filter' => 'App']))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => InteractionData::structure(),
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $responseData = $response->json('data');
        expect($responseData)->toHaveCount(1);
        expect($responseData[0]['id'])->toBe($personalLoanInteraction->id);
    });

    it('paginates interactions correctly', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        // Create 25 interactions
        InsightsInteraction::factory()->count(25)->create(['user_id' => $user->id]);

        // First page
        $response = getJson(route('api.v2.insights.interactions.index', ['page' => 1, 'per_page' => 10]))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => InteractionData::structure(),
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $responseData = $response->json();
        expect($responseData['data'])->toHaveCount(10);
        expect($responseData['meta']['current_page'])->toBe(1);
        expect($responseData['meta']['last_page'])->toBe(3);
        expect($responseData['meta']['per_page'])->toBe(10);
        expect($responseData['meta']['total'])->toBe(25);

        // Second page
        $response = getJson(route('api.v2.insights.interactions.index', ['page' => 2, 'per_page' => 10]))
            ->assertOk();

        $responseData = $response->json();
        expect($responseData['data'])->toHaveCount(10);
        expect($responseData['meta']['current_page'])->toBe(2);

        // Last page
        $response = getJson(route('api.v2.insights.interactions.index', ['page' => 3, 'per_page' => 10]))
            ->assertOk();

        $responseData = $response->json();
        expect($responseData['data'])->toHaveCount(5);
        expect($responseData['meta']['current_page'])->toBe(3);
    });

    it('paginates filtered interactions correctly', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        // Create 10 loan interactions and 5 car interactions
        InsightsInteraction::factory()->count(10)->create([
            'user_id' => $user->id,
            'title' => 'Personal Loan Application',
        ]);

        InsightsInteraction::factory()->count(5)->create([
            'user_id' => $user->id,
            'title' => 'Car Finance Inquiry',
        ]);

        $response = getJson(route('api.v2.insights.interactions.index', ['filter' => 'loan', 'page' => 1, 'per_page' => 5]))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => InteractionData::structure(),
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $responseData = $response->json();
        expect($responseData['data'])->toHaveCount(5);
        expect($responseData['meta']['total'])->toBe(10);
        expect($responseData['meta']['last_page'])->toBe(2);
    });

    it('does not return system messages', function () {
        $user = $this->resolveActor('user');
        Passport::actingAs($user);

        $interaction = InsightsInteraction::factory()
            ->withSystemMessage(content: 'System prompt message')
            ->withUserMessage(content: 'User question')
            ->withAssistantMessage(content: 'Assistant response')
            ->create(['user_id' => $user->id]);

        $response = getJson(route('api.v2.insights.interactions.index'))
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => InteractionData::structure(),
                ],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ]);

        $responseData = $response->json();
        expect($responseData['data'])->toHaveCount(1);
        expect($responseData['data'][0]['id'])->toBe($interaction->id);
        expect($responseData['data'][0]['messages'])->toHaveCount(2);
    });
});
