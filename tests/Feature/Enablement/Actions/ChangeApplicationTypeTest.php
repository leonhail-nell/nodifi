<?php

declare(strict_types=1);

use App\Enablement\Actions\ChangeApplicationType;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Kinds\Part as KindsPart;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use Illuminate\Validation\ValidationException;
use Tests\TenantedTestCase;

use function PHPUnit\Framework\assertCount;
use function PHPUnit\Framework\assertEmpty;
use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertNotEmpty;
use function PHPUnit\Framework\assertNotNull;
use function PHPUnit\Framework\assertNull;
use function PHPUnit\Framework\assertTrue;

uses(TenantedTestCase::class);

it('does not change the application type and loan type if the application are already of that type', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $application->loan->update([
        'loan_type' => LoanType::unsecured(),
        'personal_loan_reason' => 'I should not be removed',
    ]);

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        toType: ApplicantType::person(),
        isForBusinessUse: false,
        loanType: LoanType::unsecured(),
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: null,
        secondaryPersonRole: null,
    );

    assertEquals(ApplicationType::consumerIndividual(), $application->refresh()->type);
    assertEquals(Kinds\Loan::individual(), $application->loan->kind_id);
    assertNotNull($application->loan->personal_loan_reason);
    assertTrue($application->parts->isNotEmpty());
    assertEquals(LoanType::unsecured(), $application->loan->loan_type);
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
    $application->loan->update([
        'personal_loan_reason' => 'I should be removed',
    ]);

    $primaryPerson = $application->isCommercial() ? $application->people()->save(Person::make(['kind_id' => Kinds\Person::individual()])) : $application->primaryApplicant();

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        toType: $applicantType(),
        isForBusinessUse: $isForBusinessUse,
        loanType: LoanType::assetFinance(),
        primaryPerson: $primaryPerson,
        secondaryPerson: null,
        secondaryPersonRole: null,
    );

    assertEquals($newApplicationType(), $application->refresh()->type);
    assertEquals((string) $newLoanKind(), $application->loan->kind_id);
    assertNull($application->loan->personal_loan_reason);
    assertCount($partsCount, $application->parts);
})->with([
    'consumer individual to chattel mortgage' => [
        'consumerIndividual',
        fn () => ApplicantType::person(),
        true,
        fn () => ApplicationType::commercialPAYGChattelMortgage(),
        fn () => Kinds\Loan::individual(),
        1,
    ],
    'consumer individual to commerical company' => [
        'consumerIndividual',
        fn () => ApplicantType::business(),
        true,
        fn () => ApplicationType::commercialCompany(),
        fn () => Kinds\Loan::company(),
        0,
    ],
    'commercial company to chattel mortgage' => [
        'commercialEntity',
        fn () => ApplicantType::person(),
        true,
        fn () => ApplicationType::commercialPAYGChattelMortgage(),
        fn () => Kinds\Loan::individual(),
        1,
    ],
    'commercial company to consumer individual' => [
        'commercialEntity',
        fn () => ApplicantType::person(),
        false,
        fn () => ApplicationType::consumerIndividual(),
        fn () => Kinds\Loan::individual(),
        1,
    ],
    'chattell mortgage to commercial company' => [
        'commercialIndividual',
        fn () => ApplicantType::business(),
        true,
        fn () => ApplicationType::commercialCompany(),
        fn () => Kinds\Loan::company(),
        0,
    ],
    'chattell mortgage to consumer individual' => [
        'commercialIndividual',
        fn () => ApplicantType::person(),
        false,
        fn () => ApplicationType::consumerIndividual(),
        fn () => Kinds\Loan::individual(),
        1,
    ],
]);

it('throws an exception when secondary role is null', function () {
    $application = Application::factory()->{'commercialIndividual'}()->create();
    $primaryPerson = Person::make(['kind_id' => Kinds\Person::individual()]);

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        toType: ApplicantType::person(),
        isForBusinessUse: false,
        loanType: LoanType::assetFinance(),
        primaryPerson: $primaryPerson,
        secondaryPerson: Person::make(['kind_id' => Kinds\Person::individual()]),
        secondaryPersonRole: null,
    );
})->throws(
    exception: ValidationException::class,
    exceptionMessage: 'Secondary person role is required',
);

it('will attach a secondary person with a role of non borrowing spouse when changing the application', function () {
    $application = Application::factory()->{'commercialIndividual'}()->create();

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        toType: ApplicantType::person(),
        isForBusinessUse: false,
        loanType: LoanType::assetFinance(),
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
        toType: ApplicantType::person(),
        isForBusinessUse: false,
        loanType: LoanType::assetFinance(),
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
        toType: ApplicantType::person(),
        isForBusinessUse: false,
        loanType: LoanType::assetFinance(),
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: null,
        secondaryPersonRole: KindsPart::nonBorrowingSpouse(),
    );

    assertNotEmpty($application->secondaryPerson());
    assertEquals($application->secondaryPerson()->parentParts()->first()->kind_id, KindsPart::nonBorrowingSpouse());
});

it('will not create a secondary person when the application is for business use', function () {
    $application = Application::factory()->{'commercialIndividual'}()->create();

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        toType: ApplicantType::person(),
        isForBusinessUse: true,
        loanType: LoanType::assetFinance(),
        primaryPerson: $application->primaryApplicant(),
        secondaryPerson: Person::make(['kind_id' => Kinds\Person::individual()]),
        secondaryPersonRole: KindsPart::nonBorrowingSpouse(),
    );

    assertEmpty($application->secondaryPerson());
});
