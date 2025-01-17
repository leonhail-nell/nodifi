<?php

declare(strict_types=1);

use App\Enums\Applications\ApplicationFormType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Support\PartTree\PartTree;
use App\Nodifi\Support\RestructureApplication\RestructureApplication;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('restructures an empty application that has not been persisted to individual', function () {
    $application = Application::factory()->make();

    RestructureApplication::make($application)
        ->individual()
        ->consumer()
        ->secured()
        ->withPrimaryApplicant($primary = Person::factory()->create())
        ->withNonBorrowingSpouse($secondary = Person::factory()->create())
        ->save();

    expect($application->refresh())
        ->applicant_type->toBe(ApplicantType::person())
        ->application_form_type->toBe(ApplicationFormType::Individual)
        ->loan->finance_for_business_purposes->toBe(YesNo::No->value)
        ->loan->loan_type->toBe(LoanType::assetFinance()->value)
        ->type->value->toBe(ApplicationType::consumerIndividualNonBorrowingSpouse()->value)
        ->primaryApplicant()->id->toBe($primary->id)
        ->getNonBorrower()->id->toBe($secondary->id);
});

it('does not change an individual application if no changes are given', function () {
    $application = Application::factory()->consumerIndividual()->create();

    expect(RestructureApplication::make($application)->individual()->save())
        ->applicant_type->toBe(ApplicantType::person())
        ->application_form_type->toBe(ApplicationFormType::Individual)
        ->loan->finance_for_business_purposes->toBe(YesNo::No->value)
        ->loan->loan_type->toBe(LoanType::assetFinance()->value)
        ->type->value->toBe(ApplicationType::consumerIndividual()->value)
        ->primaryApplicant()->id->toBe($application->primaryApplicant()->id)
        ->getNonBorrower()->id->toBeNull()
        ->people->toHaveCount(1)
        ->parts->toHaveCount(1);
});

it('does not change an individual application with a secondary person if no changes are given', function () {
    $application = Application::factory()->consumerJoint()->create();

    expect(RestructureApplication::make($application)->individual()->save())
        ->applicant_type->toBe(ApplicantType::person())
        ->application_form_type->toBe(ApplicationFormType::Individual)
        ->loan->finance_for_business_purposes->toBe(YesNo::No->value)
        ->loan->loan_type->toBe(LoanType::assetFinance()->value)
        ->type->value->toBe(ApplicationType::consumerJoint()->value)
        ->primaryApplicant()->id->toBe($application->primaryApplicant()->id)
        ->secondaryPerson()->id->toBe($application->secondaryPerson()->id)
        ->people->toHaveCount(2)
        ->parts->toHaveCount(2);
});

it('does not change an individual application with a non-borrowing spouse if no changes are given', function () {
    $application = Application::factory()->consumerNonBorrowingSpouse()->create();

    expect(RestructureApplication::make($application)->individual()->save())
        ->applicant_type->toBe(ApplicantType::person())
        ->application_form_type->toBe(ApplicationFormType::Individual)
        ->loan->finance_for_business_purposes->toBe(YesNo::No->value)
        ->loan->loan_type->toBe(LoanType::assetFinance()->value)
        ->type->value->toBe(ApplicationType::consumerIndividualNonBorrowingSpouse()->value)
        ->primaryApplicant()->id->toBe($application->primaryApplicant()->id)
        ->getNonBorrower()->id->toBe($application->secondaryPerson()->id)
        ->people->toHaveCount(2)
        ->parts->toHaveCount(2);
});

it('restructures an existing application structure to an individual application with a default primary borrower', function (
    string $factory,
    bool $isConsumer,
    bool $isSecured,
    ApplicantType $expectedApplicantType,
    YesNo $expectedFinanceForBusinessPurposes,
    LoanType $expectedLoanType,
    ApplicationType $expectedStructure,
) {
    $application = Application::factory()->{$factory}()->create();

    $restructure = RestructureApplication::make($application)->individual();

    $isConsumer
        ? $restructure->consumer()
        : $restructure->commercial();

    $isSecured
        ? $restructure->secured()
        : $restructure->unsecured();

    $restructure->save();

    expect($application->refresh())
        ->applicant_type->toBe($expectedApplicantType)
        ->loan->finance_for_business_purposes->toBe($expectedFinanceForBusinessPurposes->value)
        ->loan->loan_type->toBe($expectedLoanType->value)
        ->type->value->toBe($expectedStructure->value)
        ->primaryApplicant()->id->not->toBeNull()
        ->secondaryPerson()->id->toBeNull();

    expect(PartTree::make($application))
        ->parts()->toHaveCount(1)
        ->people()->toHaveCount(1);
})->with([
    'business to individual secured commercial' => [
        'commercialEntity',
        false,
        true,
        fn () => ApplicantType::person(),
        fn () => YesNo::Yes,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'business to individual unsecured commercial' => [
        'commercialEntity',
        false,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::Yes,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'business to individual secured consumer' => [
        'commercialEntity',
        true,
        true,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::consumerIndividual(),
    ],
    'business to individual unsecured consumer' => [
        'commercialEntity',
        true,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::consumerIndividual(),
    ],
    'individual to individual secured commercial' => [
        'consumerIndividual',
        false,
        true,
        fn () => ApplicantType::person(),
        fn () => YesNo::Yes,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'individual to individual unsecured commercial' => [
        'consumerIndividual',
        false,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::Yes,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'individual to individual secured consumer' => [
        'commercialSoleTrader',
        true,
        true,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::consumerIndividual(),
    ],
    'business to individual unsecured consumer' => [
        'commercialSoleTrader',
        true,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::consumerIndividual(),
    ],
    'commercial to individual unsecured consumer' => [
        'commercialLending',
        true,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::consumerIndividual(),
    ],
]);

it('restructures an existing application structure to a joint individual application', function (
    string $factory,
    bool $isConsumer,
    bool $isSecured,
    ApplicantType $expectedApplicantType,
    YesNo $expectedFinanceForBusinessPurposes,
    LoanType $expectedLoanType,
    ApplicationType $expectedStructure,
) {
    $application = Application::factory()->{$factory}()->create();

    $restructure = RestructureApplication::make($application)
        ->individual()
        ->withPrimaryApplicant($primary = Person::factory()->create())
        ->withSecondApplicant($secondary = Person::factory()->create());

    $isConsumer
        ? $restructure->consumer()
        : $restructure->commercial();

    $isSecured
        ? $restructure->secured()
        : $restructure->unsecured();

    $restructure->save();

    expect($application->refresh())
        ->applicant_type->toBe($expectedApplicantType)
        ->loan->finance_for_business_purposes->toBe($expectedFinanceForBusinessPurposes->value)
        ->loan->loan_type->toBe($expectedLoanType->value)
        ->type->value->toBe($expectedStructure->value)
        ->primaryApplicant()->id->toBe($primary->id);

    if ($isConsumer) {
        expect($application)->secondaryPerson()->id->toBe($secondary->id);
    }

    if (! $isConsumer) {
        expect($application)->secondaryPerson()->id->toBeNull();
    }

    expect(PartTree::make($application))
        ->parts()->toHaveCount($isConsumer ? 2 : 1)
        ->people()->toHaveCount($isConsumer ? 2 : 1);
})->with([
    'business to individual secured commercial' => [
        'commercialTrustCompanyTrustee',
        false,
        true,
        fn () => ApplicantType::person(),
        fn () => YesNo::Yes,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'business to individual unsecured commercial' => [
        'commercialTrustCompanyTrustee',
        false,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::Yes,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'business to individual secured consumer' => [
        'commercialTrustCompanyTrustee',
        true,
        true,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::consumerJoint(),
    ],
    'business to individual unsecured consumer' => [
        'commercialTrustCompanyTrustee',
        true,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::consumerJoint(),
    ],
    'individual to individual secured commercial' => [
        'consumerIndividual',
        false,
        true,
        fn () => ApplicantType::person(),
        fn () => YesNo::Yes,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'individual to individual unsecured commercial' => [
        'commercialSoleTrader',
        false,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::Yes,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'individual to individual secured consumer' => [
        'consumerNonBorrowingSpouse',
        true,
        true,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::consumerJoint(),
    ],
    'individual to individual unsecured consumer' => [
        'commercialSoleTrader',
        true,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::consumerJoint(),
    ],
    'commercialLending to individual unsecured consumer' => [
        'commercialLending',
        true,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::consumerJoint(),
    ],
]);

it('restructures an existing business application structure to a individual with spouse application', function (
    string $factory,
    bool $isConsumer,
    bool $isSecured,
    ApplicantType $expectedApplicantType,
    YesNo $expectedFinanceForBusinessPurposes,
    LoanType $expectedLoanType,
    ApplicationType $expectedStructure,
) {
    $application = Application::factory()->{$factory}()->create();

    $restructure = RestructureApplication::make($application)
        ->individual()
        ->withPrimaryApplicant($primary = Person::factory()->create())
        ->withNonBorrowingSpouse($secondary = Person::factory()->create());

    $isConsumer
        ? $restructure->consumer()
        : $restructure->commercial();

    $isSecured
        ? $restructure->secured()
        : $restructure->unsecured();

    $restructure->save();

    expect($application->refresh())
        ->applicant_type->toBe($expectedApplicantType)
        ->loan->finance_for_business_purposes->toBe($expectedFinanceForBusinessPurposes->value)
        ->loan->loan_type->toBe($expectedLoanType->value)
        ->type->value->toBe($expectedStructure->value)
        ->primaryApplicant()->id->toBe($primary->id);

    if ($isConsumer) {
        expect($application)->secondaryPerson()->id->toBe($secondary->id);
    }

    if (! $isConsumer) {
        expect($application)->secondaryPerson()->id->toBeNull();
    }

    expect(PartTree::make($application))
        ->parts()->toHaveCount($isConsumer ? 2 : 1)
        ->people()->toHaveCount($isConsumer ? 2 : 1);
})->with([
    'business to individual secured commercial' => [
        'commercialPartnership',
        false,
        true,
        fn () => ApplicantType::person(),
        fn () => YesNo::Yes,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'business to individual unsecured commercial' => [
        'commercialPartnership',
        false,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::Yes,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'business to individual secured consumer' => [
        'commercialPartnership',
        true,
        true,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::consumerIndividualNonBorrowingSpouse(),
    ],
    'business to individual unsecured consumer' => [
        'commercialPartnership',
        true,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::consumerIndividualNonBorrowingSpouse(),
    ],
    'individual to individual secured commercial' => [
        'consumerIndividual',
        false,
        true,
        fn () => ApplicantType::person(),
        fn () => YesNo::Yes,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'individual to individual unsecured commercial' => [
        'commercialSoleTrader',
        false,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::Yes,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::commercialSoleTrader(),
    ],
    'individual to individual secured consumer' => [
        'consumerJoint',
        true,
        true,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::consumerIndividualNonBorrowingSpouse(),
    ],
    'individual to individual unsecured consumer' => [
        'commercialSoleTrader',
        true,
        false,
        fn () => ApplicantType::person(),
        fn () => YesNo::No,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::consumerIndividualNonBorrowingSpouse(),
    ],
]);

it('restructures all application structures to a business application', function (
    string $factory,
    bool $isSecured,
    LoanType $expectedLoanType,
    ApplicationType $expectedStructure,
    int $expectedParts,
) {
    $application = Application::factory()->{$factory}()->create();

    RestructureApplication::make($application)
        ->business()
        ->secured($isSecured)
        ->save();

    expect($application->refresh())
        ->applicant_type->toBe(ApplicantType::business())
        ->loan->finance_for_business_purposes->toBe(YesNo::Yes->value)
        ->loan->loan_type->toBe($expectedLoanType->value)
        ->type->value->toBe($expectedStructure->value)
        ->primaryApplicant()->toBeNull()
        ->secondaryPerson()->toBeNull();

    expect(PartTree::make($application))
        ->parts()->toHaveCount($expectedParts);
})->with([
    'consumer individual to secured' => [
        'consumerIndividual',
        true,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::commercialCompany(),
        0,
    ],
    'consumer individual to unsecured' => [
        'consumerIndividual',
        false,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::commercialCompany(),
        0,
    ],
    'sole trader to secured' => [
        'commercialIndividual',
        true,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::commercialCompany(),
        0,
    ],
    'sole trader to unsecured' => [
        'commercialIndividual',
        false,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::commercialCompany(),
        0,
    ],
    'commercial company to secured' => [
        'commercialEntity',
        true,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::commercialCompany(),
        4,
    ],
    'commercial company to unsecured' => [
        'commercialEntity',
        false,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::commercialCompany(),
        4,
    ],
    'commercial trust to secured' => [
        'commercialTrustCompanyTrustee',
        true,
        fn () => LoanType::assetFinance(),
        fn () => ApplicationType::commercialCompany(),
        4,
    ],
    'commercial trust to unsecured' => [
        'commercialTrustCompanyTrustee',
        false,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::commercialCompany(),
        4,
    ],
    'commercialLending to unsecured' => [
        'commercialLending',
        false,
        fn () => LoanType::unsecured(),
        fn () => ApplicationType::commercialCompany(),
        0,
    ],
]);

it('restructures all application structures to a commercial application', function (
    string $factory,
    bool $isSecured,
    LoanType $expectedLoanType,
    ApplicationType $expectedStructure,
    int $expectedParts,
) {
    $application = Application::factory()->{$factory}()->create();

    RestructureApplication::make($application)
        ->commercial()
        ->save();

    expect($application->refresh())
        ->applicant_type->toBe(ApplicantType::business())
        ->loan->finance_for_business_purposes->toBe(YesNo::Yes->value)
        ->loan->loan_type->toBe($expectedLoanType->value)
        ->type->value->toBe($expectedStructure->value)
        ->primaryApplicant()->toBeNull()
        ->secondaryPerson()->toBeNull();

    expect(PartTree::make($application))
        ->parts()->toHaveCount($expectedParts);
})->with([
    'consumer individual to commercial' => [
        'consumerIndividual',
        true,
        fn () => LoanType::unknown(),
        fn () => ApplicationType::commercialLending(),
        0,
    ],
    'consumer individual to commercial' => [
        'consumerIndividual',
        false,
        fn () => LoanType::unknown(),
        fn () => ApplicationType::commercialLending(),
        0,
    ],
    'sole trader to commercial' => [
        'commercialIndividual',
        true,
        fn () => LoanType::unknown(),
        fn () => ApplicationType::commercialLending(),
        0,
    ],
    'sole trader to commercial' => [
        'commercialIndividual',
        false,
        fn () => LoanType::unknown(),
        fn () => ApplicationType::commercialLending(),
        0,
    ],
    'commercial company to commercial' => [
        'commercialEntity',
        true,
        fn () => LoanType::unknown(),
        fn () => ApplicationType::commercialLending(),
        4,
    ],
    'commercial company to commercial' => [
        'commercialEntity',
        false,
        fn () => LoanType::unknown(),
        fn () => ApplicationType::commercialLending(),
        4,
    ],
    'commercial trust to commercial' => [
        'commercialTrustCompanyTrustee',
        true,
        fn () => LoanType::unknown(),
        fn () => ApplicationType::commercialLending(),
        4,
    ],
    'commercial trust to commercial' => [
        'commercialTrustCompanyTrustee',
        false,
        fn () => LoanType::unknown(),
        fn () => ApplicationType::commercialLending(),
        4,
    ],
]);
