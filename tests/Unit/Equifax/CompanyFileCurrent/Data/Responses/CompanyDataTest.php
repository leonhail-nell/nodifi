<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\CompanyData;
use App\Equifax\Enums\State;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps company data correctly', function () {
    $xml = $this->xmlFixture('equifax/company-file-current-from-xsd-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soap:Body'] ?? [];
    $company = $result['ns5:company-file-current-response']['ns5:company-file'] ?? [];

    expect(CompanyData::fromArray(Arr::get($company,
        'ns5:asic-organisation-extract.ns7:company-details'))
    )->toBeInstanceOf(CompanyData::class)
        ->name->toBe('***TEST DATABASE*** RAILESH CHIEF CATALYST OPERATOR PTY. LTD.')
        ->number->toBe('600819609')
        ->state->toBe(State::Queensland)
        ->placeOfRegistration->toBe('Test Registration Bldg')
        ->registrationDate->toDateString()->toBe('2022-10-13')
        ->reviewDate->toDateString()->toBe('2023-10-13')
        ->governanceType->toBe('Democratic')
        ->previousStateNumber->toBe('123');
});
