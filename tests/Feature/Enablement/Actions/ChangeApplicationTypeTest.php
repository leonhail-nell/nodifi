<?php

declare(strict_types=1);

use App\Enablement\Actions\ChangeApplicationType;
use App\Models\Application\Application;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use Tests\TenantedTestCase;

use function PHPUnit\Framework\assertCount;
use function PHPUnit\Framework\assertEquals;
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
        primaryPerson: null,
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

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        toType: $applicantType(),
        isForBusinessUse: $isForBusinessUse,
        loanType: LoanType::assetFinance(),
        primaryPerson: $applicantType() === ApplicantType::person() ? $application->primaryApplicant() : null,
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
        0,
    ],
    'commercial company to consumer individual' => [
        'commercialEntity',
        fn () => ApplicantType::person(),
        false,
        fn () => ApplicationType::consumerIndividual(),
        fn () => Kinds\Loan::individual(),
        0,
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
