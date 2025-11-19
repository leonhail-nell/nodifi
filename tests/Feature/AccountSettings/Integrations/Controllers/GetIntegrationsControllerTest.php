<?php

declare(strict_types=1);

namespace Tests\Feature\AccountSettings\Integrations\Controllers;

use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Application\Lender;
use App\Models\Application\LenderQuoteAlgorithm;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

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
        uri: route('api.v2.account-settings.integrations.index'),
        headers: $this->authenticateAs($actor)
    )->assertForbidden();
});

it('returns connector types and user connectors for authorised users', function () {
    config(['direct-integrations.supported_lenders' => [
        LenderSlug::Plenti->value => [
            LenderFeature::CommercialSecured,
        ],
    ]]);

    $actor = $this->resolveActor('user');

    Passport::actingAs($actor);
    LenderQuoteAlgorithm::query()->delete();
    ConnectorType::query()->delete();

    $lenderConnector = ConnectorType::factory()->create([
        'name' => 'Connector A',
        'slug' => 'connector-a',
        'lender_id' => Lender::firstWhere('slug', LenderSlug::Plenti)->id,
        'active' => true,
        'features' => LenderFeature::CommercialSecured->value,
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
        uri: route('api.v2.account-settings.integrations.index'),
    )
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJson([
            [
                'id' => $lenderConnector->id,
                'name' => 'Connector A',
                'slug' => 'connector-a',
                'lenderSlug' => LenderSlug::Plenti->value,
                'features' => [
                    'Commercial Secured',
                ],
                'isEnabled' => true,
                'isLenderIntegration' => true,
            ],
            [
                'id' => $otherConnector->id,
                'name' => 'Connector B',
                'slug' => 'connector-b',
                'lenderSlug' => '',
                'features' => [],
                'isEnabled' => false,
                'isLenderIntegration' => false,
            ],
        ]);
});

it('only returns integrations for lenders with an integration', function () {
    $actor = $this->resolveActor('user');

    Passport::actingAs($actor);
    LenderQuoteAlgorithm::query()->delete();
    ConnectorType::query()->delete();

    $lenderWithIntegration = Lender::firstWhere('slug', LenderSlug::Plenti);

    $lenderWithIntegrationButNotFeature = Lender::firstWhere('slug', LenderSlug::Pepper);

    $lenderWithoutIntegration = Lender::firstWhere('slug', LenderSlug::AFS);

    config(['direct-integrations.supported_lenders' => [
        LenderSlug::Plenti->value => [
            LenderFeature::CommercialSecured,
        ],
        LenderSlug::Pepper->value => [
            LenderFeature::ConsumerSecured,
        ],
    ]]);

    $connectorWithIntegration = ConnectorType::factory()->create([
        'name' => 'Connector A',
        'slug' => 'connector-a',
        'lender_id' => $lenderWithIntegration->id,
        'active' => true,
        'features' => LenderFeature::CommercialSecured->value,
    ]);

    $connectorWithoutIntegration = ConnectorType::factory()->create([
        'name' => 'Connector B',
        'slug' => 'connector-b',
        'lender_id' => $lenderWithoutIntegration->id,
        'features' => 8,
        'active' => true,
    ]);

    $connectorWithoutIntegrationNoFeature = ConnectorType::factory()->create([
        'name' => 'Connector C',
        'slug' => 'connector-c',
        'lender_id' => $lenderWithIntegrationButNotFeature->id,
        'features' => LenderFeature::CommercialSecured->value,
        'active' => true,
    ]);

    getJson(
        uri: route('api.v2.account-settings.integrations.index'),
    )
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJson([
            [
                'id' => $connectorWithIntegration->id,
            ],
        ]);
});
