<?php

declare(strict_types=1);

namespace Tests\Feature\AccountSettings\Integrations\Controllers;

use App\Enums\ApiGroup;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group(ApiGroup::AccountSettings->value);

use function Pest\Laravel\getJson;

beforeEach(function () {
    $this->resolveActor('user')->userSetting()->update([
        'can_select_integrations' => 1,
    ]);
});

it('return 403 on get when feature flag not enabled', function () {
    $this->resolveActor('user')->userSetting()->update([
        'can_select_integrations' => 0,
    ]);
    $actor = $this->resolveActor('user');

    getJson(
        uri: route('api.v2.account-settings.integrations.connector-types.index'),
        headers: $this->authenticateAs($actor)
    )->assertForbidden();
});

it('returns connector types and user connectors for authorised users', function () {
    $actor = $this->resolveActor('user');

    Passport::actingAs($actor);
    LenderQuoteAlgorithm::query()->delete();
    ConnectorType::query()->delete();

    $lenderConnector = ConnectorType::factory()->create([
        'name' => 'Connector A',
        'slug' => 'connector-a',
        'lender_id' => Lender::first()->id,
        'active' => true,
        'features' => 8,
    ]);

    $otherConnector = ConnectorType::factory()->create([
        'name' => 'Connector B',
        'slug' => 'connector-b',
        'lender_id' => null,
        'active' => true,
    ]);

    ConnectorType::factory()->create([
        'name' => 'Connector C (disabled)',
        'slug' => 'connector-c',
        'lender_id' => null,
        'active' => false,
        'features' => 2,
    ]);

    $connector = $actor->ownedConnectors()->save(Connector::factory()->create([
        'connector_type_id' => $lenderConnector->id,
    ]));

    getJson(
        uri: route('api.v2.account-settings.integrations.connector-types.index'),
    )
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJson([
            [
                'connectorType' => [
                    'id' => $lenderConnector->id,
                    'name' => 'Connector A',
                    'slug' => 'connector-a',
                    'lenderSlug' => 'other',
                    'features' => [
                        'Consumer Unsecured',
                    ],
                    'isLenderIntegration' => true,
                ],
                'connector' => [
                    'id' => $connector->id,
                ],
            ],
            [
                'connectorType' => [
                    'id' => $otherConnector->id,
                    'name' => 'Connector B',
                    'slug' => 'connector-b',
                    'lenderSlug' => '',
                    'features' => [],
                    'isLenderIntegration' => false,
                ],
                'connector' => null,
            ],
        ]);
});
