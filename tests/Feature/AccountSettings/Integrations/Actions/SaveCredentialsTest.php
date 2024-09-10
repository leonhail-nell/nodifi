<?php

declare(strict_types=1);

use App\AccountSettings\Integrations\Actions\SaveCredentials;
use App\Enums\ConnectorTypeSlug;
use App\Lenders\Integrations\SocietyOne\Requests\TestCredentialsRequest;
use App\Lenders\Integrations\Wisr\Requests\GetPartners;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Illuminate\Validation\ValidationException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('LenderConnectors');

beforeEach(function () {
    $this->saveCredentials = app(SaveCredentials::class);
});

it('creates a new connector for a user', function () {
    Saloon::fake([
        GetPartners::class => MockResponse::fixture('lenders/wisr/get-partners-by-email'),
    ]);

    $user = $this->resolveActor('user');
    $connectorType = ConnectorType::firstWhere('slug', ConnectorTypeSlug::Wisr->value);

    $this->saveCredentials->__invoke(
        user: $user,
        connectorType: $connectorType,
        settings: [
            'email' => 'foo@bar.com',
        ],
    );

    expect($user->refresh()->ownedConnectors->first->isType(ConnectorTypeSlug::Wisr))
        ->settings->partnerId->toBe('35e0dcd2-a198-4a9f-b424-a6e6c8f0df8f')
        ->settings->partnerCompanyId->toBe('24902aab-ebf9-466c-8c4a-1d2b9f2f222d');
});

it('updates an existing connector for a user', function () {
    Saloon::fake([
        GetPartners::class => MockResponse::fixture('lenders/wisr/get-partners-by-email'),
    ]);

    $user = $this->resolveActor('user');
    $connector = $user->ownedConnectors()->save(
        Connector::factory()->wisr()->create([
            'id' => '1234',
            'settings' => null,
        ])
    );
    $connectorType = ConnectorType::firstWhere('slug', ConnectorTypeSlug::Wisr->value);

    $this->saveCredentials->__invoke(
        user: $user,
        connectorType: $connectorType,
        settings: [
            'email' => 'foo@bar.com',
        ],
    );

    expect($user->refresh()->ownedConnectors->first->isType(ConnectorTypeSlug::Wisr))
        ->id->toBe('1234')
        ->settings->partnerId->toBe('35e0dcd2-a198-4a9f-b424-a6e6c8f0df8f')
        ->settings->partnerCompanyId->toBe('24902aab-ebf9-466c-8c4a-1d2b9f2f222d');
});

it('fails if the provided credentials are invalid.', function () {
    Saloon::fake([
        TestCredentialsRequest::class => MockResponse::fixture('lenders/society-one/forbidden'),
    ]);

    $user = $this->resolveActor('user');
    $connectorType = ConnectorType::firstWhere('slug', ConnectorTypeSlug::SocietyOne->value);

    $this->saveCredentials->__invoke(
        user: $user,
        connectorType: $connectorType,
        settings: [
            'aggregator-id' => 'foo',
            'broker-id' => 'bar',
            'api-key' => 'baz',
        ],
    );
})->throws(
    ValidationException::class,
    'The provided lender credentials could not be used to connect to the lender. Please ensure the credentials are valid.',
);
