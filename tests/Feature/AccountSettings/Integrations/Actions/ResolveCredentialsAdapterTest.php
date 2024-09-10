<?php

declare(strict_types=1);

use App\AccountSettings\Integrations\Actions\ResolveCredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\DefaultCredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\WisrCredentialsAdapter;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\Integrations\SimpleKyc\Credentials\SimpleKyc;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Lenders\Integrations\Wisr\Credentials\Wisr;
use App\Models\Application\ConnectorType;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('LenderConnectors');

beforeEach(function () {
    $this->action = app(ResolveCredentialsAdapter::class);
});

it('resolves an adapter for each active connector type', function () {
    foreach (ConnectorType::active()->get() as $connectorType) {
        $this->action->__invoke(Credentials::forConnectorType($connectorType));
    }
})->throwsNoExceptions();

it('resolves the wisr adapter', function () {
    expect($this->action->__invoke(Wisr::class))->toBeInstanceOf(WisrCredentialsAdapter::class);
});

it('resolves the default adapter for a connector type', function () {
    expect($this->action->__invoke(SocietyOne::class))->toBeInstanceOf(DefaultCredentialsAdapter::class);
});

it('fails when the adapter could not be resolved', function () {
    $this->action->__invoke(SimpleKyc::class);
})->throws(
    CredentialsException::class,
    'The provided credentials class `App\Lenders\Integrations\SimpleKyc\Credentials\SimpleKyc` has not been adapted for use with this feature. You will need to create an adapter, or use `App\AccountSettings\Integrations\CredentialsAdapters\DefaultCredentialsAdapter`.'
);
