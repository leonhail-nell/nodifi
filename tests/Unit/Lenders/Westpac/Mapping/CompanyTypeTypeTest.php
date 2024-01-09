<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyTypeType;
use App\Lenders\Integrations\Westpac\Enum\CompanyType\CompanyTypeName;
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

it('correctly maps company type', function () {
    $dto = CompanyTypeType::fromBusiness(Business::first());

    $this->assertValidUlid($dto->UniqueID);
    expect($dto->companyTypeName)->toBe(CompanyTypeName::PtyLtd);
});

it('correctly serialises company applicant', function () {
    $dto = tap(CompanyTypeType::fromBusiness($business = Business::first()), function (CompanyTypeType $dto) {
        $dto = $dto->toArray();

        $this->assertValidUlid($dto['_attributes']['UniqueID']);
        expect($dto['CompanyTypeName'])->toBe('PtyLtd');
    });

    expect(
        $this->xmlWithoutKeys($dto->toArray(), ['UniqueID', 'Reference'])
    )->toMatchSnapshot();
});
