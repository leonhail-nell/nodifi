<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\FinancialReportData;
use App\Equifax\Enums\YesNo;
use Illuminate\Support\Arr;
use Tests\TenantedTestCase;
use Vyuldashev\XmlToArray\XmlToArray;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps financial reports correctly', function () {
    $xml = $this->xmlFixture('equifax/company-file-current-from-xsd-response');
    $result = XmlToArray::convert($xml)['soapenv:Envelope']['soap:Body'];
    $company = $result['ns5:company-file-current-response']['ns5:company-file'];

    expect(FinancialReportData::fromArray(Arr::get(
        $company,
        'ns5:asic-organisation-extract.ns7:financial-reports.ns7:financial-report'
    )))->toBeInstanceOf(FinancialReportData::class)
        ->balancedDate->toDateString()->toBe('2023-02-01')
        ->reportDueDate->toDateString()->toBe('2024-08-03')
        ->agmDueDate->toDateString()->toBe('2025-01-01')
        ->extendedAgmDueDate->toDateString()->toBe('2025-01-01')
        ->agmHeldDate->toDateString()->toBe('2022-12-01')
        ->outstanding->toBe(YesNo::No);
});
