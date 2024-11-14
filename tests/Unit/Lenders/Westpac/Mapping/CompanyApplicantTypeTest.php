<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\DataTransferObjects\CompanyApplicantType;
use App\Lenders\Integrations\Westpac\Enum\ApplicantRole;
use App\Lenders\Integrations\Westpac\Enum\ApplicantType;
use App\Lenders\Integrations\Westpac\Enum\CompanyType\CompanyTypeName;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use App\Nodifi\ModelStore;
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

it('correctly maps company applicant', function () {
    $dto = CompanyApplicantType::fromBusiness($business = Business::first());

    expect($dto->UniqueID)->toBe(ModelStore::get($business));
    expect($dto->applicantRole)->toBe(ApplicantRole::Borrower);
    expect($dto->applicantType)->toBe(ApplicantType::Company);
    expect($dto->hasAssetsLiabilities)->toBe(YesNo::No);
    expect($dto->hasFinancialAnalysis)->toBe(YesNo::No);
    expect($dto->ApraRegulated)->toBe(YesNo::No);
    expect($dto->contactName)->toBe('John Scenarioone');
    expect($dto->contactJobPosition)->toBe('Director');

    expect($dto->company->companyTypeName)->toBe(CompanyTypeName::PtyLtd);

    $this->assertValidUlid($dto->verification->UniqueID);
    expect($dto->verification->businessCustomer)->toBe(YesNo::No);
});

it('correctly serialises company applicant', function () {
    $dto = tap(CompanyApplicantType::fromBusiness($business = Business::first()), function (CompanyApplicantType $dto) use ($business) {
        $dto = $dto->toArray();

        expect($dto['_attributes']['UniqueID'])->toBe(ModelStore::get($business));
        expect($dto['ApplicantRole'])->toBe('Borrower');
        expect($dto['ApplicantType'])->toBe('Company');
        expect($dto['Company']['CompanyTypeName'])->toBe('PtyLtd');
        expect($dto['ContactDetails']['Addresses']['Address'][0]['StartAndEndDates']['StartDate'])->toBe('1/2/2015');
        expect($dto['ContactDetails']['Addresses']['Address'][0]['StartAndEndDates']['CurrentDate'])->toBe('Yes');
    });

    expect(
        $this->xmlWithoutKeys($dto->toArray(), ['UniqueID', 'Reference'])
    )->toMatchSnapshot();
});

it('should not map key contact person as contact name', function () {
    $business = Business::first();

    $business->application->parts->first->isDirector()->forceFill([
        'kind_id' => (string) PartKind::keyContact(),
    ])->save();

    $dto = CompanyApplicantType::fromBusiness($business->refresh());

    expect($dto->contactName)->toBeNull();
    expect($dto->contactJobPosition)->toBeNull();
});
