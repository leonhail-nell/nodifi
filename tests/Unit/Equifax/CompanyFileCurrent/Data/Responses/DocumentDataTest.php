<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\DocumentData;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps document data correctly', function () {
    $xml = $this->xmlFixture('equifax/equifax-company-file-current-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soapenv:Body'];
    $company = $result['ns5:company-file-current-response']['ns5:company-file'];

    expect(DocumentData::fromArray(Arr::get($company,
        'ns5:asic-organisation-extract.ns7:document-list.ns7:document.0'))
    )->toBeInstanceOf(DocumentData::class)
        ->number->toBe('326166131')
        ->receivedDate->toDateString()->toBe('2022-10-14')
        ->formCode->toBe('6010')
        ->processedDate->toDateString()->toBe('2022-10-14')
        ->effectiveDate->toDateString()->toBe('2022-10-14')
        ->additionalDocuments->toBe('APPLICATION FOR VOLUNTARY DEREGISTRATION OF A COMPANY');
});
