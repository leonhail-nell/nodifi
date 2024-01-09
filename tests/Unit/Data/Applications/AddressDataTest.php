<?php

declare(strict_types=1);

use App\Data\Applications\AddressData;
use App\Models\Application\Address;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Data');

it('creates the data object', function (): void {
    $this->assertInstanceOf(
        AddressData::class,
        AddressData::from(Address::factory()->create())
    );
});

it('creates from empty model', function (): void {
    $this->assertInstanceOf(
        AddressData::class,
        AddressData::from(Address::make())
    );
});
