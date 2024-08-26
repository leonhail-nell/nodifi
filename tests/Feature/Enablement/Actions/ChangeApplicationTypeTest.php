<?php

declare(strict_types=1);

use App\Enablement\Actions\ChangeApplicationType;
use App\Models\Application\Application;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\ApplicationType;
use Tests\TenantedTestCase;

use function PHPUnit\Framework\assertCount;
use function PHPUnit\Framework\assertEquals;
use function PHPUnit\Framework\assertNotNull;
use function PHPUnit\Framework\assertNull;
use function PHPUnit\Framework\assertTrue;

uses(TenantedTestCase::class);

it('does not change the application type if the application is already of that type', function () {
    $application = Application::factory()->consumerIndividual()->create();
    $application->loan->update([
        'personal_loan_reason' => 'I should not be removed',
    ]);

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        toType: ApplicantType::person(),
        isForBusinessUse: false,
    );

    assertEquals(ApplicationType::consumerIndividual(), $application->refresh()->type);
    assertEquals(Kinds\Loan::individual(), $application->loan->kind_id);
    assertNotNull($application->loan->personal_loan_reason);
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
    $application->loan->update([
        'personal_loan_reason' => 'I should be removed',
    ]);

    app(ChangeApplicationType::class)->__invoke(
        application: $application,
        toType: $applicantType(),
        isForBusinessUse: $isForBusinessUse,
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
