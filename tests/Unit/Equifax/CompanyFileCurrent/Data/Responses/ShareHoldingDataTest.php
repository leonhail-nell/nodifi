<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\AddressData;
use App\Equifax\CompanyFileCurrent\Data\Responses\OfficerData;
use App\Equifax\CompanyFileCurrent\Data\Responses\ShareHoldingData;
use App\Equifax\Enums\YesNo;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps share holding data correctly', function () {
    $xml = $this->xmlFixture('equifax/equifax-company-file-current-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soapenv:Body'];
    $company = $result['ns5:company-file-current-response']['ns5:company-file'];

    expect($shareHolder = ShareHoldingData::fromArray(Arr::get($company,
        'ns5:asic-organisation-extract.ns7:share-holdings.ns7:share-holding.0'))
    )->toBeInstanceOf(ShareHoldingData::class)
        ->type->toBe('current')
        ->class->toBe('BAN')
        ->numberHeld->toBe('10')
        ->beneficiallyOwned->toBe(YesNo::Yes)
        ->fullyPaid->toBe(YesNo::Yes)
        ->member->toBeInstanceOf(OfficerData::class)
        ->and($shareHolder->member)
        ->jointHolder->toBe(YesNo::No)
        ->appointmentDate->toBeNull()
        ->name->toBe('OLGA HARRY BATTERHAMSYN')
        ->address->toBeInstanceOf(AddressData::class);
});
