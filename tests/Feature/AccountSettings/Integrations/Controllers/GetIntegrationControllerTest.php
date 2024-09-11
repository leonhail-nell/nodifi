<?php

declare(strict_types=1);

use App\Enums\ConnectorTypeSlug;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\getJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->user = $this->resolveActor('user');

    $this->user->userSetting->update([
        'can_select_integrations' => true,
    ]);

    Passport::actingAs($this->user);
});

it('returns integration data for a user and connector type', function () {
    $societyOneConnector = Connector::factory()->societyOne()->create([
        'owner_user_id' => $this->user->id,
    ]);

    getJson(route('api.v2.account-settings.integrations.connector-types.show', [
        'connectorType' => ConnectorType::firstWhere('slug', ConnectorTypeSlug::SocietyOne->value)->id,
    ]))
        ->assertOk()
        ->assertJson([
            'connectorType' => [
                'name' => 'Society One Submission',
                'slug' => 'connector-submission-society-one',
                'lenderSlug' => 'society-one',
                'features' => [
                    'Consumer Unsecured',
                ],
                'isLenderIntegration' => true,
            ],
            'fields' => [
                [
                    'type' => 'Password',
                    'label' => 'Aggregator Id',
                    'name' => 'aggregator-id',
                    'value' => $societyOneConnector->settings->aggregatorId,
                    'options' => [],
                ],
                [
                    'type' => 'Password',
                    'label' => 'Broker Id',
                    'name' => 'broker-id',
                    'value' => $societyOneConnector->settings->brokerId,
                    'options' => [],
                ],
                [
                    'type' => 'Password',
                    'label' => 'Api Key',
                    'name' => 'api-key',
                    'value' => $societyOneConnector->settings->apiKey,
                    'options' => [],
                ],
            ],
        ]);
});

it('handles the invalid case where a user has two connectors of a type', function () {
    withoutExceptionHandling();

    Connector::factory()->societyOne()->create([
        'owner_user_id' => $this->user->id,
    ]);

    Connector::factory()->societyOne()->create([
        'owner_user_id' => $this->user->id,
    ]);

    getJson(route('api.v2.account-settings.integrations.connector-types.show', [
        'connectorType' => ConnectorType::firstWhere('slug', ConnectorTypeSlug::SocietyOne->value)->id,
    ]));
})->throws(
    CredentialsException::class,
    'Multiple credentials found for user `8` and connector type `connector-submission-society-one`. A user should only have one set of credentials per connector type.',
);

it('does not return connectors for incative connector types', function () {
    getJson(route('api.v2.account-settings.integrations.connector-types.show', [
        'connectorType' => ConnectorType::firstWhere('slug', ConnectorTypeSlug::SimpleKyc->value)->id,
    ]))
        ->assertNotFound();
});
