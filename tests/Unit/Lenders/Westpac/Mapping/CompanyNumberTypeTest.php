<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType;
use App\Models\Application\Business;
use Database\Seeders\Scenarios\CompanyWithPrivateMotorVehicleSale;
use Illuminate\Support\Facades\Date;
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

it('correctly maps company number', function () {
    $dto = CompanyApplicantType::fromBusiness(Business::first());

    $this->assertValidUlid($dto->companyNumber->UniqueID);
    expect($dto->companyNumber->ABN)->toBe('19619419028');
    expect($dto->companyNumber->ACN)->toBe('619419028');
    expect(Date::parse('2015-02-01')->equalTo($dto->companyNumber->dateABNRegistered))->toBeTrue();
});

it('correctly serialises company name', function () {
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType */
    $dto = tap(CompanyApplicantType::fromBusiness(Business::first()), function (CompanyApplicantType $dto) {
        $dto = $dto->toArray();

        $this->assertValidUlid($dto['CompanyNumber']['_attributes']['UniqueID']);
        expect($dto['CompanyNumber']['ABN'])->toBe('19619419028');
        expect($dto['CompanyNumber']['ACN'])->toBe('619419028');
        expect($dto['CompanyNumber']['DateABNRegistered'])->toBe('1/2/2015');
    });

    expect(
        $this->xmlWithoutUniqueIdentifiers($dto->companyNumber->toArray())
    )->toMatchSnapshot();
});
