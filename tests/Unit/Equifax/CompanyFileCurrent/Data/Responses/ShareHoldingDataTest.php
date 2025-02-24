<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\AddressData;
use App\Equifax\CompanyFileCurrent\Data\Responses\OfficerData;
use App\Equifax\CompanyFileCurrent\Data\Responses\OfficerOrganisationData;
use App\Equifax\CompanyFileCurrent\Data\Responses\ShareHoldingData;
use App\Equifax\Enums\YesNo;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

beforeEach(function () {
    $xml = $this->xmlFixture('equifax/company-file-current-from-xsd-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soap:Body'];
    $this->company = $result['ns5:company-file-current-response']['ns5:company-file'];
});

it('maps share holding data correctly', function () {
    expect($shareHolder = ShareHoldingData::fromArray(Arr::get($this->company,
        'ns5:asic-organisation-extract.ns7:share-holdings.ns7:share-holding.0'))
    )->toBeInstanceOf(ShareHoldingData::class)
        ->type->toBe('current')
        ->class->toBe('BAN')
        ->numberHeld->toBe('10')
        ->beneficiallyOwned->toBe(YesNo::Yes)
        ->fullyPaid->toBe(YesNo::Yes)
        ->members->toHaveCount(1)
        ->and($shareHolder->members->first())
        ->toBeInstanceOf(OfficerData::class)
        ->jointHolder->toBe(YesNo::No)
        ->appointmentDate->toBeNull()
        ->name->toBe('OLGA HARRY BATTERHAMSYN')
        ->address->toBeInstanceOf(AddressData::class)
        ->class->toBe('BAN')
        ->numberHeld->toBe('10')
        ->beneficiallyOwned->toBe(YesNo::Yes);
});

it('maps the organisation details correctly', function () {
    expect(
        $shareHolder = ShareHoldingData::fromArray(Arr::get(
            $this->company,
            'ns5:asic-organisation-extract.ns7:share-holdings.ns7:share-holding.1'
        ))
    )->toBeInstanceOf(ShareHoldingData::class)
        ->type->toBe('current')
        ->class->toBe('ORD1')
        ->numberHeld->toBe('1')
        ->beneficiallyOwned->toBe(YesNo::Yes)
        ->fullyPaid->toBe(YesNo::Yes)
        ->members->toHaveCount(1)
        ->and($member = $shareHolder->members->first())
        ->jointHolder->toBe(YesNo::No)
        ->appointmentDate->toBeNull()
        ->address->toBeInstanceOf(AddressData::class)
        ->and($member->organisation)
        ->toBeInstanceOf(OfficerOrganisationData::class)
        ->number->toBe('050361987')
        ->numberHeading->toBe('ARBN')
        ->memberName->toBe('INFOBROKER TEST RACN RELATIONAL EXTRACT TRUST');
});
