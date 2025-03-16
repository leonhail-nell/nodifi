<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\AddressData;
use App\Equifax\CompanyFileCurrent\Data\Responses\RegistrySummaryData;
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

    expect(
        $registSummary = RegistrySummaryData::fromArray(
            Arr::get($company, 'ns5:australian-business-registry-summary'))
    )->toBeInstanceOf(RegistrySummaryData::class)
        ->abn->toBe('600819609')
        ->abnSuppliedDate->toDateString()->toBe('2022-10-28')
        ->legalName->toBe('BUK TUNISIA SINKHOLE WIDE PTY LTD')
        ->abnStatus->toBe('ACT')
        ->abnStatusFromDate->toDateString()->toBe('2022-10-11')
        ->entityTypeIndicator->toBe('PRV')
        ->and($registSummary->businessAddress)
        ->toBeInstanceOf(AddressData::class)
        ->street->toBe('45 BELLOMBI STREET')
        ->locality->toBe('CAMPSIE')
        ->state->toBe(State::NewSouthWales)
        ->postcode->toBe('2194')
        ->careOfText->toBeEmpty();
});

it('always returns address data if no address', function () {
    $xml = $this->xmlFixture('equifax/company-file-current-from-xsd-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soap:Body'] ?? [];
    $company = $result['ns5:company-file-current-response']['ns5:company-file'] ?? [];

    $company['ns5:australian-business-registry-summary']['ns6:business-address'] = [];

    expect(
        $registSummary = RegistrySummaryData::fromArray(
            Arr::get($company, 'ns5:australian-business-registry-summary')
        )
    )->toBeInstanceOf(RegistrySummaryData::class)
        ->abn->toBe('600819609')
        ->and($registSummary->businessAddress)
        ->toBeInstanceOf(AddressData::class)
        ->street->toBeEmpty()
        ->locality->toBeEmpty()
        ->state->toBeNull()
        ->postcode->toBeEmpty();
});
