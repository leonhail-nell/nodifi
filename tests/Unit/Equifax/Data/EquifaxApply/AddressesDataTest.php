<?php

declare(strict_types=1);

use App\Equifax\Data\EquifaxApply\Address\AddressData;
use App\Equifax\Data\EquifaxApply\Address\AddressesData;
use App\Equifax\Enums\AddressType;
use App\Equifax\Enums\CountryCode;
use Tests\Fakes\Equifax\FakeEquifaxApplyRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps address data without previous address', function () {
    $request = new FakeEquifaxApplyRequest([
        'previousAddress' => null,
    ]);

    expect($data = AddressesData::from($request))
        ->address->toHaveCount(1)
        ->and($data->address->first())
        ->type->toBe(AddressType::Current)
        ->unitNumber->toBe('12')
        ->streetNumber->toBe('4')
        ->streetName->toBe('Hunstman')
        ->streetType->toBe('CTR')
        ->suburb->toBe('Pyrmont')
        ->state->toBe('NSW')
        ->postcode->toBe('2011')
        ->countryCode->toBe(CountryCode::Australia);
});

it('maps address data with previous and current address', function () {
    expect($dto = AddressesData::fromRequest(new FakeEquifaxApplyRequest))
        ->address->toHaveCount(2)
        ->address->toContainOnlyInstancesOf(AddressData::class)
        ->address->first()
        ->type->toBe(AddressType::Current)
        ->and($dto->address->last())
        ->type->toBe(AddressType::Previous);
});
