<?php

declare(strict_types=1);

use App\Enablement\Actions\ChangeApplicationType;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Enums\PrivacyDisclosureStatus;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Part as KindsPart;

use App\Nodifi\Enum\Values\ApplicationType;
use Tests\TenantedTestCase;

use function PHPUnit\Framework\assertCount;
use function PHPUnit\Framework\assertEmpty;
use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertNotEmpty;
use function PHPUnit\Framework\assertNull;
use function PHPUnit\Framework\assertTrue;

uses(TenantedTestCase::class);

it('does not change the application type if the application are already of that type', function () {
    $application = Application::factory()->consumerIndividual()->create();

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        type: ApplicationFormType::Individual,
        isForBusinessUse: false,
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: null,
        secondaryPersonRole: null,
    );

    assertEquals(ApplicationType::consumerIndividual(), $application->refresh()->type);
    assertEquals(Kinds\Loan::individual(), $application->loan->kind_id);
    assertNull($application->loan->personal_loan_reason);
    assertTrue($application->parts->isNotEmpty());
});

it('changes the application type', function (
    string $factoryApplicationType,
    callable $applicantType,
    bool $isForBusinessUse,
    callable $newApplicationType,
    callable $newLoanKind,
    int $partsCount,
) {
    $application = Application::factory()->{$factoryApplicationType}()->create();

    $primaryPerson = $application->isCommercial() ? $application->people()->save(Person::make(['kind_id' => Kinds\Person::individual()])) : $application->primaryApplicant();

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        type: $applicantType(),
        isForBusinessUse: $isForBusinessUse,
        primaryPerson: $primaryPerson,
        secondaryPerson: null,
        secondaryPersonRole: null,
    );

    assertEquals($newApplicationType(), $application->refresh()->type);
    assertEquals((string) $newLoanKind(), $application->loan->kind_id);
    assertCount($partsCount, $application->parts);
})->with([
    'consumer individual to sole trader' => [
        'consumerIndividual',
        fn () => ApplicationFormType::Individual,
        true,
        fn () => ApplicationType::commercialSoleTrader(),
        fn () => Kinds\Loan::soleTrader(),
        1,
    ],
    'consumer individual to commerical company' => [
        'consumerIndividual',
        fn () => ApplicationFormType::Business,
        true,
        fn () => ApplicationType::commercialCompany(),
        fn () => Kinds\Loan::company(),
        0,
    ],
    'commercial company to sole trader' => [
        'commercialEntity',
        fn () => ApplicationFormType::Individual,
        true,
        fn () => ApplicationType::commercialSoleTrader(),
        fn () => Kinds\Loan::soleTrader(),
        1,
    ],
    'commercial company to consumer individual' => [
        'commercialEntity',
        fn () => ApplicationFormType::Individual,
        false,
        fn () => ApplicationType::consumerIndividual(),
        fn () => Kinds\Loan::individual(),
        1,
    ],
    'chattell mortgage to commercial company' => [
        'commercialIndividual',
        fn () => ApplicationFormType::Business,
        true,
        fn () => ApplicationType::commercialCompany(),
        fn () => Kinds\Loan::company(),
        0,
    ],
    'chattell mortgage to consumer individual' => [
        'commercialIndividual',
        fn () => ApplicationFormType::Individual,
        false,
        fn () => ApplicationType::consumerIndividual(),
        fn () => Kinds\Loan::individual(),
        1,
    ],
    'commercial company to commercial' => [
        'commercialEntity',
        fn () => ApplicationFormType::Commercial,
        false,
        fn () => ApplicationType::commercialLending(),
        fn () => Kinds\Loan::company(),
        4,
    ],
]);

it('will attach a secondary person with a role of non borrowing spouse when changing the application', function () {
    $application = Application::factory()->{'commercialIndividual'}()->create();

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        type: ApplicationFormType::Individual,
        isForBusinessUse: false,
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: Person::make(['kind_id' => Kinds\Person::individual()]),
        secondaryPersonRole: KindsPart::nonBorrowingSpouse(),
    );

    assertNotEmpty($application->secondaryPerson());
    assertEquals($application->secondaryPerson()->parentParts()->first()->kind_id, KindsPart::nonBorrowingSpouse());
});

it('will attach a secondary person with a role of applicant when changing the application', function () {
    $application = Application::factory()->{'commercialIndividual'}()->create();

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        type: ApplicationFormType::Individual,
        isForBusinessUse: false,
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: Person::make(['kind_id' => Kinds\Person::individual()]),
        secondaryPersonRole: KindsPart::applicant(),
    );

    assertNotEmpty($application->secondaryPerson());
    assertEquals($application->secondaryPerson()->parentParts()->first()->kind_id, KindsPart::applicant());
});

it('will create a new secondary person with a role of non borrowing spouse when changing the application', function () {
    $application = Application::factory()->{'commercialIndividual'}()->create();

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        type: ApplicationFormType::Individual,
        isForBusinessUse: false,
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: null,
        secondaryPersonRole: KindsPart::nonBorrowingSpouse(),
    );

    assertNotEmpty($application->secondaryPerson());
    assertEquals($application->secondaryPerson()->parentParts()->first()->kind_id, KindsPart::nonBorrowingSpouse());
});

it('will not create a non-borrowing spouse when the application is for business use', function () {
    $application = Application::factory()->{'commercialIndividual'}()->create();

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        type: ApplicationFormType::Individual,
        isForBusinessUse: true,
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: Person::make(['kind_id' => Kinds\Person::individual()]),
        secondaryPersonRole: KindsPart::nonBorrowingSpouse(),
    );

    assertEmpty($application->secondaryPerson());
});

it('will create a secondary applicant when the application is for business use', function () {
    $application = Application::factory()->{'commercialIndividual'}()->create();

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        type: ApplicationFormType::Individual,
        isForBusinessUse: true,
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: Person::make(['kind_id' => Kinds\Person::individual()]),
        secondaryPersonRole: KindsPart::applicant(),
    );

    assertNotEmpty($application->secondaryPerson());
    assertEquals($application->secondaryPerson()->parentParts()->first()->kind_id, KindsPart::applicant());
});

it('will void current privacy for people', function () {
    $application = Application::factory()->commercialIndividual()->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        $privacyDisclosure = PrivacyDisclosure::factory()->current()->create()
    );

    $application->privacyDisclosures()->save($privacyDisclosure);

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        type: ApplicationFormType::Individual,
        isForBusinessUse: false,
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: null,
        secondaryPersonRole: null,
    );

    tap($privacyDisclosure->refresh(), function (PrivacyDisclosure $privacyDisclosure) use ($application) {
        expect($privacyDisclosure->status)->toBe(PrivacyDisclosureStatus::Void);
        expect($application->primaryApplicant()->privacyDisclosure)->toBeEmpty();
    });
});

it('will void multiple current privacy for people', function () {
    $application = Application::factory()->consumerJoint()->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        $pdPrimaryPerson = PrivacyDisclosure::factory()->current()->create()
    );

    $application->secondaryPerson()->privacyDisclosures()->save(
        $pdSecondaryPerson = PrivacyDisclosure::factory()->current()->create()
    );

    $application->privacyDisclosures()->saveMany([
        $pdPrimaryPerson, $pdSecondaryPerson,
    ]);

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        type: ApplicationFormType::Individual,
        isForBusinessUse: false,
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: Person::make(['kind_id' => Kinds\Person::individual()]),
        secondaryPersonRole: KindsPart::nonBorrowingSpouse(),
    );

    tap($pdPrimaryPerson->refresh(), function (PrivacyDisclosure $privacyDisclosure) use ($application) {
        expect($privacyDisclosure->status)->toBe(PrivacyDisclosureStatus::Void);
        expect($application->primaryApplicant()->privacyDisclosure)->toBeEmpty();
    });

    tap($pdSecondaryPerson->refresh(), function (PrivacyDisclosure $privacyDisclosure) use ($application) {
        expect($privacyDisclosure->status)->toBe(PrivacyDisclosureStatus::Void);
        expect($application->secondaryPerson()->privacyDisclosure)->toBeEmpty();
    });
});

it('will still void primary applicant current privacy disclosure when other people dont have one', function () {
    $application = Application::factory()->consumerJoint()->create();

    $application->primaryApplicant()->privacyDisclosures()->save(
        $pdPrimaryPerson = PrivacyDisclosure::factory()->current()->create()
    );

    $application->privacyDisclosures()->save($pdPrimaryPerson);

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        type: ApplicationFormType::Individual,
        isForBusinessUse: false,
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: Person::make(['kind_id' => Kinds\Person::individual()]),
        secondaryPersonRole: KindsPart::nonBorrowingSpouse(),
    );

    tap($pdPrimaryPerson->refresh(), function (PrivacyDisclosure $privacyDisclosure) use ($application) {
        expect($privacyDisclosure->status)->toBe(PrivacyDisclosureStatus::Void);
        expect($application->primaryApplicant()->privacyDisclosure)->toBeEmpty();
    });

    expect($application->secondaryPerson()->privacyDisclosure)->toBeEmpty();
});

it('updates the loan details to ensure they are accurate for the new application taxonomy', function () {
    $application = Application::factory()->commercialSoleTrader()->create();

    $application->loan->update([
        'product_type' => ProductType::LeaseNovatedLease,
        'lct_applies' => true,
        'is_gst_exempt' => true,
        'is_car_loan' => true,
    ]);

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        type: ApplicationFormType::Individual,
        isForBusinessUse: false,
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: Person::make(['kind_id' => Kinds\Person::individual()]),
        secondaryPersonRole: KindsPart::nonBorrowingSpouse(),
    );

    expect($application->refresh()->loan)
        ->lct_applies->toBeFalse()
        ->is_gst_exempt->toBeFalse()
        ->is_car_loan->toBeFalse();
});
