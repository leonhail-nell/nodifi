<?php

declare(strict_types=1);

use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Ppsr\Data\SearchCriteria\SearchCriteriaData as BaseSearchCriteriaData;
use App\Equifax\Ppsr\Data\SearchCriteriaData;
use Tests\Fakes\Equifax\FakePpsrRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps search criteria data correctly', function () {
    expect($dto = SearchCriteriaData::fromPpsrFormRequest(new FakePpsrRequest()))
        ->customersRequestMessageId->toBe('123')
        ->customersUserDefinedFields->toBeEmpty()
        ->and($dto->searchCriteria)
        ->toBeInstanceOf(BaseSearchCriteriaData::class)
        ->serialNumber->toBe('test-serial-number')
        ->serialNumberType->toBe(SerialNumberType::MotorVehicleManufacturersNumber)
        ->and($dto->toArray())
        ->toMatchSnapshot();
});

it('maps search criteria data for registration number', function () {
    expect(SearchCriteriaData::fromPpsrFormRequest(new FakePpsrRequest([
        'searchTerm' => 'test-registration-number',
        'searchMethod' => SearchMethod::RegistrationNumber->value,
    ])))
        ->customersRequestMessageId->toBe('123')
        ->customersUserDefinedFields->toBeEmpty()
        ->searchCriteria->toBeInstanceOf(BaseSearchCriteriaData::class)
        ->searchCriteria->registrationNumber->toBe('test-registration-number')
        ->toArray()
        ->toMatchSnapshot();
});
