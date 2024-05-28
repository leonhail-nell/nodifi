<?php

declare(strict_types=1);

use App\Equifax\Enums\SearchMethod;
use App\Equifax\Ppsr\Data\RegistrationNumberSearchData;
use App\Equifax\Ppsr\Data\SearchCriteriaData;
use Tests\Fakes\Equifax\FakePpsrRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps registration number search array correctly', function () {
    expect($dto = RegistrationNumberSearchData::fromPpsrFormRequest(new FakePpsrRequest([
        'searchMethod' => SearchMethod::RegistrationNumber->value,
        'searchTerm' => 'test-registration-number',
    ])))
        ->toArray()
        ->toMatchArray([
            'data:SearchByRegistrationNumberRequestType' => [
                'data:CustomersRequestMessageId' => '123',
                'data:CustomersUserDefinedFields' => [],
                'data:SearchCriteria' => [
                    'data:RegistrationNumber' => 'test-registration-number',
                ],
            ],
            'veda:searchCertificateRequired' => 'true',
        ]);
});

it('maps registration number search objects correctly', function () {
    expect($dto = RegistrationNumberSearchData::fromPpsrFormRequest(new FakePpsrRequest([
        'searchMethod' => SearchMethod::RegistrationNumber->value,
        'searchTerm' => 'test-registration-number',
    ])))
        ->toBeInstanceOf(RegistrationNumberSearchData::class)
        ->and($dto->searchByRegistrationNumberRequestType)
        ->toBeInstanceOf(SearchCriteriaData::class)
        ->customersRequestMessageId->toBe('123')
        ->customersUserDefinedFields->toBeEmpty()
        ->searchCriteria->registrationNumber->toBe('test-registration-number');
});
