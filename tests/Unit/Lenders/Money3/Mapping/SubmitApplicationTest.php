<?php

namespace Tests\Unit\Lenders\Money3\Mapping;

use App\Lenders\Integrations\Money3\DataTransferObjects\SubmitApplication;
use App\Lenders\Integrations\Money3\Enum\LoanType;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Enum\Values\LoanType as NodifiLoanType;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class SubmitApplicationTest extends ApplicationSubmissionTest
{
    /** @test */
    public function it_correctly_sets_broker_loan_reference_id()
    {
        $this->application->primaryApplicant()->update([
            'first_name' => 'Nezuko',
            'last_name' => 'Kamado',
        ]);

        $submitApp = SubmitApplication::fromModel($this->application)->toArray();

        $this->assertSame($this->application->guid, $submitApp['brokerLoanReferenceId']);
    }

    /** @test */
    public function it_correctly_makes_purpose()
    {
        $this->application->purchases->first()->update([
            'make' => 'Toyota',
            'model' => 'Hatchback',
            'year_of_manufacture' => '2023',
        ]);

        $submitApp = SubmitApplication::fromModel($this->application)->toArray();

        $this->assertSame('To purchase 2023, Toyota, Hatchback', $submitApp['purpose']);
    }

    /** @test */
    public function it_omits_security_when_application_is_unsecured()
    {
        $this->application->loan->update([
            'loan_type' => NodifiLoanType::unsecured(),
        ]);

        $submitApp = SubmitApplication::fromModel($this->application)->toArray();

        $this->assertArrayNotHasKey('security', $submitApp);
    }

    /**
     * @test
     *
     * @dataProvider loanTypeProvider
     */
    public function it_correctly_sets_loan_type_if_other_is_not_selected(
        callable $loanType,
        LoanType $expected
    ) {
        $this->application->loan->update([
            'loan_type' => $loanType(),
            'personal_loan_reason' => PersonalLoanReason::homeImprovements()->value,
        ]);

        $this->application->purchases->first()->update([
            'kind' => PurchaseKind::motorVehicle()->value,
        ]);

        $submitApp = SubmitApplication::fromModel($this->application);

        $this->assertTrue($submitApp->loanType->equals($expected));
    }

    /**
     * @test
     *
     * @dataProvider loanTypeOtherProvider
     */
    public function it_correctly_sets_loan_type_if_other_is_selected(
        callable $loanType,
        LoanType $expected
    ) {
        $this->application->loan->update([
            'loan_type' => $loanType(),
            'lender' => [
                'money3' => [
                    'loanType' => LoanType::emergencyExpenses(),
                ],
            ],
        ]);

        $submitApp = SubmitApplication::fromModel($this->application);

        $this->assertTrue($submitApp->loanType->equals($expected));
    }

    public function loanTypeProvider(): iterable
    {
        yield 'Secured' => [
            fn () => NodifiLoanType::assetFinance()->value,
            LoanType::carPurchase(),
        ];

        yield 'Unsecured' => [
            fn () => NodifiLoanType::unsecured()->value,
            LoanType::repairsRenovations(),
        ];
    }

    public function loanTypeOtherProvider(): iterable
    {
        yield 'Secured' => [
            fn () => NodifiLoanType::assetFinance()->value,
            LoanType::emergencyExpenses(),
        ];

        yield 'Unsecured' => [
            fn () => NodifiLoanType::unsecured()->value,
            LoanType::emergencyExpenses(),
        ];
    }
}
