<?php

declare(strict_types=1);

use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Ppsr\Data\SearchCriteriaData;
use App\Equifax\Ppsr\Data\SerialNumberSearchData;
use Tests\Fakes\Equifax\FakePpsrRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps serial number search objects correctly', function () {
    expect($dto = SerialNumberSearchData::fromPpsrFormRequest(new FakePpsrRequest()))
        ->toBeInstanceOf(SerialNumberSearchData::class)
        ->and($dto->searchBySerialNumberRequestType)
        ->toBeInstanceOf(SearchCriteriaData::class)
        ->customersRequestMessageId->toBe('123')
        ->customersUserDefinedFields->toBeEmpty()
        ->searchCriteria->serialNumber->toBe('test-serial-number')
        ->searchCriteria->serialNumberType->toBe(SerialNumberType::MotorVehicleManufacturersNumber);
});

it('matches serial number search array correctly', function () {
    expect($dto = SerialNumberSearchData::fromPpsrFormRequest(new FakePpsrRequest()))
        ->toArray()
        ->toMatchSnapshot();
});
