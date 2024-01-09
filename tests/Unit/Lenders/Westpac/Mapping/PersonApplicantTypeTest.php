<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Enums\YesNo;
use App\Lenders\Integrations\Westpac\DataTransferObjects\PersonApplicantType;
use App\Lenders\Integrations\Westpac\Enum;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\ModelStore;
use App\Nodifi\Money\Money;
use Database\Seeders\Scenarios\IndividualPartnershipWithPrivateToolsOfTradeSale;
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
    $this->seedScenario(IndividualPartnershipWithPrivateToolsOfTradeSale::class, LenderSlug::Westpac);
});

it('correctly maps person applicant', function () {
    $dto = PersonApplicantType::fromPerson($person = Person::first());

    expect($dto->UniqueID)->toBe(ModelStore::get($person));
    expect($dto->applicantType)->toBe(Enum\ApplicantType::Individual);
    expect($dto->applicantRole)->toBe(Enum\ApplicantRole::Guarantor);
    expect($dto->hasAssetsLiabilities)->toBe(YesNo::Yes);
    expect($dto->hasFinancialAnalysis)->toBe(YesNo::No);
    expect($dto->isPropertyOwner)->toBe(YesNo::No);
    expect($dto->propertyValue)->toEqual(Money::make(0));
    expect($dto->mortgageBalance)->toEqual(Money::make(0));
    expect($dto->currentOccupation)->toBe('Squid Jigging');
    expect($dto->industry)->toBe('0414Q');
    expect(Date::parse('2003-05-17')->equalTo($dto->dateOfBirth))->toBeTrue();
    expect($dto->sex)->toBe(Enum\Sex::Female);

    expect($this->xmlWithoutKeys($dto->toArray(), [
        'UniqueID',
        'Reference',
        'PartnershipReference',
    ]))->toMatchSnapshot();
});

it('correctly serialises person applicant', function () {
    $person = Person::first();

    tap(PersonApplicantType::fromPerson($person)->toArray(), function (array $dto) use ($person) {
        expect($dto['_attributes']['UniqueID'])->toBe(ModelStore::get($person));
        expect($dto['ApplicantType'])->toBe('Individual');
        expect($dto['ApplicantRole'])->toBe('Guarantor');
        expect($dto['HasAssetsLiabilities'])->toBe('Yes');
        expect($dto['HasFinancialAnalysis'])->toBe('No');
        expect($dto['IsPropertyOwner'])->toBe('No');
        $this->assertArrayNotHasKey('PropertyValue', $dto);
        $this->assertArrayNotHasKey('MortgageBalance', $dto);
        expect($dto['CurrentOccupation'])->toBe('Squid Jigging');
        expect($dto['Industry'])->toBe('0414Q');
        expect($dto['DateOfBirth'])->toBe('17/5/2003');
        expect($dto['Sex'])->toBe('Female');
        $this->assertArrayNotHasKey('CurrentIndustryStartDate', $dto);
    });
});

it('includes partnership reference if person is a partner', function () {
    $application = Application::first();
    $business = $application->businesses->first();

    foreach ($application->people as $person) {
        $dto = PersonApplicantType::fromPerson($person);

        expect($dto->partnershipReference)->toBe(ModelStore::get($business));
    }
});
