<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType;
use App\Models\Application\Business;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Tests\Concerns\MatchesSnapshots;
use Tests\Concerns\ValidatesUlids;
use Tests\TenantedTestCase;

uses(
    TenantedTestCase::class,
    MatchesSnapshots::class,
    ValidatesUlids::class,
)->group('Lenders', 'Lenders-Mapping', 'Lenders-Westpac', 'Lenders-Westpac-Mapping');

beforeEach(function () {
    $this->seedScenario(CompanyWithPrivateMotorVehicleSale::class, LenderSlug::Westpac);
});

it('correctly maps company name', function () {
    $dto = CompanyApplicantType::fromBusiness(Business::first());

    $this->assertValidUlid($dto->companyName->UniqueID);
    expect($dto->companyName->businessName)->toBe("John's Construction");
    expect($dto->companyName->companyFullName)->toBe('John Smiths Construction');
});

it('correctly serialises company name', function () {
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType */
    $dto = tap(CompanyApplicantType::fromBusiness(Business::first()), function (CompanyApplicantType $dto) {
        $dto = $dto->toArray();

        $this->assertValidUlid($dto['CompanyName']['_attributes']['UniqueID']);
        expect($dto['CompanyName']['BusinessName'])->toBe("John's Construction");
        expect($dto['CompanyName']['CompanyFullName'])->toBe('John Smiths Construction');
    });

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->companyName->toArray())
    )->toMatchSnapshot();
});
