<?php

declare(strict_types=1);

use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Ppsr\Data\SearchCriteriaData;
use App\Equifax\Ppsr\Data\SerialNumberBodyData;
use App\Equifax\Ppsr\Data\SerialNumberSearchData;
use Tests\Fakes\Equifax\FakePpsrRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps serial number body array correctly', function () {
    expect($dto = SerialNumberBodyData::fromPpsrFormRequest(new FakePpsrRequest()))
        ->toArray()
        ->toMatchSnapshot();
});

it('maps serial number body objects correctly', function () {
    expect($dto = SerialNumberBodyData::fromPpsrFormRequest(new FakePpsrRequest()))
        ->toBeInstanceOf(SerialNumberBodyData::class)
        ->serialNumberSearchRequest->toBeInstanceOf(SerialNumberSearchData::class)
        ->and($dto->serialNumberSearchRequest->searchBySerialNumberRequestType)
        ->toBeInstanceOf(SearchCriteriaData::class)
        ->customersRequestMessageId->toBe('123')
        ->customersUserDefinedFields->toBeEmpty()
        ->searchCriteria->serialNumber->toBe('test-serial-number')
        ->searchCriteria->serialNumberType->toBe(SerialNumberType::MotorVehicleManufacturersNumber);
});
