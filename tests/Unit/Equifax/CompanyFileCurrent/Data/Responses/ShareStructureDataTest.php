<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\ShareStructureData;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps share structure data correctly', function () {
    $xml = $this->xmlFixture('equifax/equifax-company-file-current-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soapenv:Body'];
    $company = $result['ns5:company-file-current-response']['ns5:company-file'];

    expect(ShareStructureData::fromArray(Arr::get($company,
        'ns5:asic-organisation-extract.ns7:share-structure.ns7:share-capital'))
    )->toBeInstanceOf(ShareStructureData::class)
        ->type->toBe('current')
        ->class->toBe('BANANA')
        ->shares->toBe('30')
        ->totalAmountPaid->toDecimal()->toBe('10.00')
        ->totalAmountDue->toDecimal()->toBe('0.00');
});
