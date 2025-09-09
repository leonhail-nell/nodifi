<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Http\Controllers\GetDefaultPromptsController;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Feature::define(NodifiInsights::class, true);
});

describe(GetDefaultPromptsController::class, function () {
    it('authenticates the endpoint', function () {
        getJson(route('api.v2.insights.interactions.prompts'))
            ->assertUnauthorized();
    });

    it('gets the default prompts', function () {
        Passport::actingAs($this->resolveActor('user'));

        getJson(
            uri: route('api.v2.insights.interactions.prompts'),
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('systemRole')
                ->has('taskPrompt'));
    });
});
