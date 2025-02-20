<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\AddressData;
use App\Equifax\Enums\State;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps address data correctly', function () {
    $xml = $this->xmlFixture('equifax/company-file-current-from-xsd-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soap:Body'] ?? [];
    $company = $result['ns5:company-file-current-response']['ns5:company-file'] ?? [];
    $addresses = Arr::get(
        $company,
        'ns5:asic-organisation-extract.ns7:company-addresses.ns7:company-address'
    );

    expect(
        $address = AddressData::collection(collect($addresses)->map(
            fn ($addresses) => AddressData::fromArray($addresses)
        ))
    )
        ->toHaveCount(2)
        ->and($address->first())
        ->type->toBe('Registered Office')
        ->startDate->toDateString()->toBe('2022-10-13')
        ->street->toBe('45 BELLOMBI STREET')
        ->locality->toBe('CAMPSIE')
        ->state->toBe(State::NewSouthWales)
        ->postcode->toBe('2194')
        ->careOfText->toBe('Gina Brown');
});
