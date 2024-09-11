<?php

declare(strict_types=1);

use App\Enums\ConnectorTypeSlug;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\Integrations\SocietyOne\Requests\TestCredentialsRequest;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Laravel\Passport\Passport;
use Saloon\Http\Faking\MockResponse;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;
use function Pest\Laravel\withoutExceptionHandling;

uses(TenantedTestCase::class);

beforeEach(function () {
    $this->user = $this->resolveActor('user');

    $this->user->userSetting->update([
        'can_select_integrations' => true,
    ]);

    Passport::actingAs($this->user);
});

it('creates a new connector', function () {
    Saloon::fake([
        TestCredentialsRequest::class => MockResponse::make(),
    ]);

    patchJson(
        uri: route('api.v2.account-settings.integrations.connector-types.update', [
            'connectorType' => $connectorTypeId = ConnectorType::firstWhere('slug', ConnectorTypeSlug::SocietyOne->value)->id,
        ]),
        data: [
            'aggregator-id' => 'foo',
            'broker-id' => 'bar',
            'api-key' => 'baz',
        ]
    )
        ->assertNoContent();

    expect(Connector::first())
        ->owner_user_id->toBe($this->user->id)
        ->connector_type_id->toBe($connectorTypeId)
        ->settings->aggregatorId->toBe('foo')
        ->settings->brokerId->toBe('bar')
        ->settings->apiKey->toBe('baz');
});

it('updates an existing connector', function () {
    $connector = Connector::factory()->societyOne()->create([
        'owner_user_id' => $this->user->id,
    ]);

    Saloon::fake([
        TestCredentialsRequest::class => MockResponse::make(),
    ]);

    patchJson(
        uri: route('api.v2.account-settings.integrations.connector-types.update', [
            'connectorType' => $connectorTypeId = ConnectorType::firstWhere('slug', ConnectorTypeSlug::SocietyOne->value)->id,
        ]),
        data: [
            'aggregator-id' => 'foo',
            'broker-id' => 'bar',
            'api-key' => 'baz',
        ]
    )
        ->assertNoContent();

    expect(Connector::count())->toBeOne();

    expect($connector->refresh())
        ->owner_user_id->toBe($this->user->id)
        ->connector_type_id->toBe($connectorTypeId)
        ->settings->aggregatorId->toBe('foo')
        ->settings->brokerId->toBe('bar')
        ->settings->apiKey->toBe('baz');
});

it('handles the invalid case where a user has two connectors of a type', function () {
    withoutExceptionHandling();

    Connector::factory()->societyOne()->create([
        'owner_user_id' => $this->user->id,
    ]);

    Connector::factory()->societyOne()->create([
        'owner_user_id' => $this->user->id,
    ]);

    patchJson(route('api.v2.account-settings.integrations.connector-types.update', [
        'connectorType' => ConnectorType::firstWhere('slug', ConnectorTypeSlug::SocietyOne->value)->id,
    ]));
})->throws(
    CredentialsException::class,
    'Multiple credentials found for user `8` and connector type `connector-submission-society-one`. A user should only have one set of credentials per connector type.',
);

it('does not update an inactive connector', function () {
    patchJson(route('api.v2.account-settings.integrations.connector-types.update', [
        'connectorType' => ConnectorType::firstWhere('slug', ConnectorTypeSlug::SimpleKyc->value)->id,
    ]))
        ->assertNotFound();
});
