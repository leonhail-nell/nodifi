<?php

declare(strict_types=1);

use App\Equifax\CompanyFileCurrent\Data\Responses\CompanyData;
use App\Equifax\CompanyFileCurrent\Data\Responses\CompanyFileCurrentData;
use App\Equifax\CompanyFileCurrent\Data\Responses\OrganisationData;
use App\Equifax\CompanyFileCurrent\Data\Responses\RegistrySummaryData;
use App\Equifax\CompanyFileCurrent\Data\Responses\ShareStructureData;
use App\Equifax\Enums\YesNo;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-CompanyFileCurrent');

it('maps company file current data correctly', function () {
    $xml = $this->xmlFixture('equifax/company-file-current-from-xsd-response');

    expect(CompanyFileCurrentData::fromCompanyFileCurrent($xml))
        ->equifaxId->toBe('241203-81644-3B382')
        ->searchDate->toDateString()->toBe('2024-07-16')
        ->hasExternalAdminDocuments->toBe(YesNo::Yes)
        ->registrySummary->toBeInstanceOf(RegistrySummaryData::class)
        ->company->toBeInstanceOf(CompanyData::class)
        ->organisation->toBeInstanceOf(OrganisationData::class)
        ->addresses->toHaveCount(2)
        ->officers->toHaveCount(5)
        ->shareStructure->toBeInstanceOf(ShareStructureData::class)
        ->shareHoldings->toHaveCount(2)
        ->documents->toHaveCount(2)
        ->externalAdminDocuments->toHaveCount(2)
        ->preAsicDocuments->toHaveCount(1)
        ->financialReports->toHaveCount(1)
        ->annualReturns->toHaveCount(1)
        ->charges->toHaveCount(1);
});
