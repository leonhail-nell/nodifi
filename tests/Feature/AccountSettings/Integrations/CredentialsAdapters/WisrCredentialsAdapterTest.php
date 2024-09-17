<?php

declare(strict_types=1);

use App\AccountSettings\Integrations\CredentialsAdapters\WisrCredentialsAdapter;
use App\Enums\ConnectorTypeSlug;
use App\Lenders\Integrations\Wisr\Credentials\Wisr;
use App\Lenders\Integrations\Wisr\Requests\GetPartners;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use Illuminate\Validation\ValidationException;
use Saloon\Http\Faking\MockResponse;
use Saloon\Laravel\Saloon;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('LenderConnectors');

beforeEach(function () {
    $this->adapter = app(WisrCredentialsAdapter::class);
});

it('gets the fields from wisr credentials', function () {
    $credentials = Connector::factory()->wisr()->create();

    expect(collect($this->adapter->toFields($credentials->type, $credentials))->toArray())->toEqualCanonicalizing([
        [
            'type' => 'Email',
            'label' => 'Email',
            'name' => 'email',
            'value' => '',
            'options' => [],
            'isMaskedInput' => false,
        ],
    ]);
});

it('gets the fields from wisr credentials with a populated email', function () {
    $credentials = Connector::factory()->wisr()->create();

    $credentials->update([
        'settings' => Wisr::make([
            'partner-id' => 'one',
            'partner-company-id' => 'two',
            'accredited-email' => 'foo@bar.com',
        ]),
    ]);

    expect(collect($this->adapter->toFields($credentials->type, $credentials))->toArray())->toEqualCanonicalizing([
        [
            'type' => 'Email',
            'label' => 'Email',
            'name' => 'email',
            'value' => 'foo@bar.com',
            'options' => [],
            'isMaskedInput' => false,
        ],
    ]);
});

it('gets the fields from the wisr connector type', function () {
    $credentials = Connector::factory()->wisr()->create();

    expect(collect($this->adapter->toFields($credentials->type, $credentials))->toArray())->toEqualCanonicalizing([
        [
            'type' => 'Email',
            'label' => 'Email',
            'name' => 'email',
            'value' => '',
            'options' => [],
            'isMaskedInput' => false,
        ],
    ]);
});

it('creates credentials from a partner email', function () {
    Saloon::fake([
        GetPartners::class => MockResponse::fixture('lenders/wisr/get-partners-by-email'),
    ]);

    $credentials = $this->adapter->toCredentials(
        ConnectorType::firstWhere('slug', ConnectorTypeSlug::Wisr->value),
        [
            'email' => 'foo@bar.com',
        ],
    );

    expect($credentials)
        ->partnerId->toBe('35e0dcd2-a198-4a9f-b424-a6e6c8f0df8f')
        ->partnerCompanyId->toBe('24902aab-ebf9-466c-8c4a-1d2b9f2f222d')
        ->accreditedEmail->toBe('foo@bar.com');
});

it('validates the partner email', function () {
    config(['services.wisr.partner-company-ids' => []]);

    $credentials = $this->adapter->toCredentials(
        ConnectorType::firstWhere('slug', ConnectorTypeSlug::Wisr->value),
        [
            'email' => 'foo@bar.com',
        ],
    );
})->throws(
    ValidationException::class,
    'A Wisr partner is not associated with this email.',
);
