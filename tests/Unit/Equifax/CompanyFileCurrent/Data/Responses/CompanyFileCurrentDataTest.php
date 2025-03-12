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
        ->charges->toHaveCount(1)
        ->generalMessages->toHaveCount(1);
});

it('maps general messages correctly', function (
    string $fixture,
    string $expected,
) {
    $xml = $this->xmlFixture("equifax/company-file-current/{$fixture}");

    expect($dto = CompanyFileCurrentData::fromCompanyFileCurrent($xml)->generalMessages)
        ->toHaveCount(1)
        ->and($dto->first())
        ->toBe($expected);
})->with([
    'Company Alloy Orange' => [
        'alloy-orange-beach-ride-response',
        "COMPANY DETAILS WERE EXTRACTED FROM ASIC'S SYSTEM ON 13/10/2024 AT 14:40",
    ],
    'Company Lad Germany Sandbar' => [
        'lad-germany-sandbar-wide-response',
        "COMPANY DETAILS WERE EXTRACTED FROM ASIC'S SYSTEM ON 02/02/2024 AT 18:04",
    ],
]);

it('returns multiple general messages', function () {
    $xml = $this->xmlFixture('equifax/company-file-current/arsenic-response');

    expect($dto = CompanyFileCurrentData::fromCompanyFileCurrent($xml)->generalMessages)
        ->toHaveCount(2)
        ->and($dto[0])
        ->toBe("COMPANY DETAILS WERE EXTRACTED FROM ASIC'S SYSTEM ON 08/10/2024 AT 21:33")
        ->and($dto[1])
        ->toBe('This company is registered as a charity with the Australian Charities and Not-for-Profits Commission (ACNC). For further information on the charity, including the address for service, details of responsible persons (for example company directors)and financial reports, search the Charities register at www.acnc.gov.au.');
});
