<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\AddressData;
use App\Equifax\Enums\State;
use Illuminate\Support\Arr;
use Spatie\LaravelData\DataCollection;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps address data correctly', function () {
    $xml = $this->xmlFixture('equifax/equifax-company-file-current-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soapenv:Body'] ?? [];
    $company = $result['ns5:company-file-current-response']['ns5:company-file'] ?? [];

    expect($address = AddressData::collection(Arr::get($company,
        'ns5:asic-organisation-extract.ns7:company-addresses.ns7:company-address'))
    )->toBeInstanceOf(DataCollection::class)
        ->and($address->first())
        ->type->toBe('Registered Office')
        ->startDate->toBe('2022-10-13')
        ->street->toBe('45 BELLOMBI STREET')
        ->locality->toBe('CAMPSIE')
        ->state->toBe(State::NewSouthWales)
        ->postcode->toBe('2194')
        ->and($address)->toHaveCount(2);
});

it('returns empty array if no address given', function () {
    expect(AddressData::fromArray([]))->toBeNull();
});
