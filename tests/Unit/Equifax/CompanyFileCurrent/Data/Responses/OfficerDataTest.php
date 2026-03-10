<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\AddressData;
use App\Equifax\CompanyFileCurrent\Data\Responses\CourtDetailData;
use App\Equifax\CompanyFileCurrent\Data\Responses\OfficerData;
use App\Equifax\CompanyFileCurrent\Enums\OfficerType;
use App\Equifax\Enums\State;
use App\Equifax\Enums\YesNo;
use Illuminate\Support\Arr;
use Spatie\LaravelData\DataCollection;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

beforeEach(function () {
    $xml = $this->xmlFixture('equifax/company-file-current-from-xsd-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soap:Body'];
    $company = $result['ns5:company-file-current-response']['ns5:company-file'];
    $this->officers = Arr::get(
        $company,
        'ns5:asic-organisation-extract.ns7:company-officers.ns7:company-officer',
        []
    );
});

it('maps officer data correctly', function () {
    expect($officers = OfficerData::collect(collect($this->officers)->map(
        fn ($officer) => OfficerData::fromArray($officer)
    ), DataCollection::class))->toBeInstanceOf(DataCollection::class)
        ->toHaveCount(5)
        ->and($officers[0])
        ->toBeInstanceOf(OfficerData::class)
        ->type->toBe(OfficerType::Individual)
        ->role->toBe('Director')
        ->jointHolder->toBeNull()
        ->appointmentDate->toDateString()->toBe('2022-10-13')
        ->ceaseDate->toDateString()->toBe('2024-10-13')
        ->name->toBe('NORMA ZACHARIAH RATNASYN')
        ->familyName->toBe('RATNASYN')
        ->birthDetail->date->toDateString()->toBe('1978-03-31')
        ->birthDetail->locality->toBe('BAMAGA')
        ->hasCessationDocuments->toBe(YesNo::Yes)

        ->and($officers[0]->courtdetail)
        ->toBeInstanceOf(CourtDetailData::class)
        ->description->toBe('Test Court')
        ->state->toBe(State::NewSouthWales)
        ->applicationNumber->toBe('123')
        ->applicationYear->toBe('2024')
        ->and($officers[0]->address)
        ->toBeInstanceOf(AddressData::class)
        ->type->toBeEmpty()
        ->startDate->toBeNull()
        ->street->toBe('103 BROUGHTON STREET')
        ->locality->toBe('KIRRIBILLI')
        ->state->toBe(State::NewSouthWales)
        ->postcode->toBe('2061')

        ->and($officers[1])
        ->toBeInstanceOf(OfficerData::class)
        ->type->toBe(OfficerType::Organisation)
        ->role->toBe('Director')
        ->jointHolder->toBeNull()
        ->appointmentDate->toDateString()->toBe('2022-10-13')
        ->ceaseDate->toBeNull()
        ->hasCessationDocuments->toBe(YesNo::No)
        ->and($officers[1]->organisation)
        ->number->toBe('800012')
        ->numberHeading->toBe('Org')
        ->officerName->toBe('Onic Inc')
        ->australianBusinessNumber->toBe('90786452');
});

it('always returns address data if officer has no address', function () {
    $this->officers[0]['ns7:address'] = [];

    expect($dto = OfficerData::fromArray($this->officers[0]))
        ->toBeInstanceOf(OfficerData::class)
        ->type->toBe(OfficerType::Individual)
        ->and($dto->address)
        ->toBeInstanceOf(AddressData::class)
        ->type->toBeEmpty()
        ->startDate->toBeNull()
        ->street->toBeEmpty()
        ->locality->toBeEmpty()
        ->state->toBeEmpty()
        ->postcode->toBeEmpty();
});
