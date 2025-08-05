<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Enums\Insight;
use App\Insights\Http\Controllers\GetInteractionPromptsController;
use Database\Seeders\Tenant\App\InsightsInteractionPromptsSeeder;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Feature::define(NodifiInsights::class, true);
});

describe(GetInteractionPromptsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.insights.interactions.prompts'))->assertUnauthorized();
    });

    it('fails without providing a feature', function () {
        Passport::actingAs($this->resolveActor('user'));

        getJson(
            uri: route('api.v2.insights.interactions.prompts'),
        )->assertUnprocessable();
    });

    it('gets a list of available prompts', function () {
        $this->seed(InsightsInteractionPromptsSeeder::class);

        Passport::actingAs($this->resolveActor('user'));

        getJson(
            uri: route('api.v2.insights.interactions.prompts', [
                'insight' => Insight::KnowledgeBase,
            ]),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('name', 'Nodi the Knowledgeable - (v1)')
                )
            );
    });
});
