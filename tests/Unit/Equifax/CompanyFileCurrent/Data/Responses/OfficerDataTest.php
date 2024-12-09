<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\AddressData;
use App\Equifax\CompanyFileCurrent\Data\Responses\OfficerData;
use App\Equifax\Enums\State;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps officer data correctly', function () {
    $xml = $this->xmlFixture('equifax/equifax-company-file-current-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soapenv:Body'];
    $company = $result['ns5:company-file-current-response']['ns5:company-file'];

    expect($officer = OfficerData::fromArray(Arr::get($company,
        'ns5:asic-organisation-extract.ns7:company-officers.ns7:company-officer.0'))
    )->toBeInstanceOf(OfficerData::class)
        ->type->toBe('current')
        ->role->toBe('Director')
        ->jointHolder->toBeNull()
        ->appointmentDate->toDateString()->toBe('2022-10-13')
        ->birthDate->toDateString()->toBe('1978-03-31')
        ->birthPlace->toBe('BAMAGA')
        ->address->toBeInstanceOf(AddressData::class)
        ->and($officer->address)
        ->type->toBeNull()
        ->startDate->toBeNull()
        ->street->toBe('103 BROUGHTON STREET')
        ->locality->toBe('KIRRIBILLI')
        ->state->toBe(State::NewSouthWales)
        ->postcode->toBe('2061');
});
