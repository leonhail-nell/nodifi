<?php

declare(strict_types=1);

use App\Equifax\Enums\SearchMethod;
use App\Equifax\Ppsr\Data\RegistrationNumberBodyData;
use App\Equifax\Ppsr\Data\RegistrationNumberSearchData;
use App\Equifax\Ppsr\Data\SearchCriteriaData;
use Tests\Fakes\Equifax\FakePpsrRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps registration number body array correctly', function () {
    expect($dto = RegistrationNumberBodyData::fromPpsrFormRequest(new FakePpsrRequest([
        'searchMethod' => SearchMethod::RegistrationNumber->value,
        'searchTerm' => 'test-registration-number',
    ])))
        ->toArray()
        ->toMatchSnapshot();
});

it('maps registration number body objects correctly', function () {
    expect($dto = RegistrationNumberBodyData::fromPpsrFormRequest(new FakePpsrRequest([
        'searchMethod' => SearchMethod::RegistrationNumber->value,
        'searchTerm' => 'test-registration-number',
    ])))
        ->toBeInstanceOf(RegistrationNumberBodyData::class)
        ->registrationNumberSearchRequest->toBeInstanceOf(RegistrationNumberSearchData::class)
        ->and($dto->registrationNumberSearchRequest->searchByRegistrationNumberRequestType)
        ->toBeInstanceOf(SearchCriteriaData::class)
        ->customersRequestMessageId->toBe('123')
        ->customersUserDefinedFields->toBeEmpty()
        ->searchCriteria->registrationNumber->toBe('test-registration-number');
});
