<?php

declare(strict_types=1);

use App\Features\NodifiInsights;
use App\Insights\Http\Controllers\DeleteInteractionController;
use App\Models\Application\InsightsInteraction;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\deleteJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Feature::define(NodifiInsights::class, true);
});

describe(DeleteInteractionController::class, function () {
    it('authenticates the endpoint', function () {
        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        deleteJson(route('api.v2.insights.interactions.destroy', [
            'interaction' => $interaction->id,
        ]))
            ->assertUnauthorized();
    });

    it('soft deletes existing interaction', function () {
        Passport::actingAs($this->resolveActor('user'));

        $interaction = InsightsInteraction::factory()
            ->withUser()
            ->create();

        deleteJson(
            uri: route('api.v2.insights.interactions.destroy', [
                'interaction' => $interaction->id,
            ])
        )
            ->assertNoContent();

        $this->assertSoftDeleted('insights_interactions', [
            'id' => $interaction->id,
        ]);
    });

    it('returns no content if interaction does not exist', function () {
        Passport::actingAs($this->resolveActor('user'));

        deleteJson(
            uri: route('api.v2.insights.interactions.destroy', [
                'interaction' => 'non-existent-id',
            ])
        )
            ->assertNotFound();
    });
});
