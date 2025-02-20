<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\OrganisationData;
use App\Equifax\Enums\YesNo;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps organisation data correctly', function () {
    $xml = $this->xmlFixture('equifax/company-file-current-from-xsd-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soap:Body'];
    $company = $result['ns5:company-file-current-response']['ns5:company-file'];

    expect(OrganisationData::fromArray(Arr::get($company,
        'ns5:asic-organisation-extract.ns7:organisation-details.ns7:organisation-detail'))
    )->toBeInstanceOf(OrganisationData::class)
        ->documentNumber->toBe('326166131')
        ->startDate->toDateString()->toBe('2022-10-14')
        ->endDate->toDateString()->toBe('2024-10-14')
        ->name->toBe('RAILESH CHIEF CATALYST OPERATOR PTY. LTD.')
        ->status->toBe('Strike-Off Action In Progress')
        ->class->toBe('Limited By Shares')
        ->subClass->toBe('Proprietary Company')
        ->nameStartDate->toDateString()->toBe('2022-10-13')
        ->organisationType->toBe('Australian Proprietary Company')
        ->disclosingEntity->toBe(YesNo::No);
});
