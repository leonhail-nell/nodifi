<?php

namespace Tests\Unit\Lenders\Money3\Mapping;

use App\Lenders\Integrations\Money3\DataTransferObjects\SubmitApplication;
use App\Lenders\Integrations\Money3\Enum\LoanType;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds\Expense as KindsExpense;
use App\Nodifi\Enum\Kinds\Purchase as PurchaseKind;
use App\Nodifi\Enum\Values\LoanType as NodifiLoanType;
use App\Nodifi\Enum\Values\PersonalLoanReason;
use App\Nodifi\Enum\Values\State;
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

        $this->assertSame($this->application->guid.'-'.$this->application->lenderSubmission->id, $submitApp['brokerLoanReferenceId']);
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

    /** @test */
    public function it_removes_address_if_state_outside_australia()
    {
        $asset = $this->application->primaryApplicant()->assets->first->isOwnerOccupied();
        $asset->address->update([
            'state' => (string) State::outsideAustralia(),
        ]);

        $this->assertEmpty(SubmitApplication::fromModel($this->application)->residentialAssets);
    }

    /** @test */
    public function it_omits_security_when_purchase_is_other_equipment()
    {
        $this->application->purchases->first()->forceFill([
            'kind_id' => (string) PurchaseKind::computerHardware(),
        ])->save();

        $submitApp = SubmitApplication::fromModel($this->application)->toArray();

        $this->assertArrayNotHasKey('security', $submitApp);
    }

    /** @test */
    public function it_should_return_expenses_even_having_living_expenses_only()
    {
        $this->application->expenses()->delete();

        $expense = $this->application->primaryApplicant()->expenses()->save(
            Expense::factory()->livingExpenses()->create()
        );
        $this->application->expenses()->save($expense);

        $submitApp = SubmitApplication::fromModel($this->application)->toArray();

        $this->assertNotEmpty($submitApp['expenses']);
    }

    /** @test */
    public function it_exclude_own_outright_expenses()
    {
        $this->application->expenses()->delete();

        $expense1 = $this->application->primaryApplicant()->expenses()->save(
            Expense::factory()->livingExpenses()->create()
        );
        $this->application->expenses()->save($expense1);
        // living expenses are 7 in default

        $expense2 = $this->application->primaryApplicant()->expenses()->save(
            Expense::factory()->make([
                'kind_id' => (string) KindsExpense::ownOutright(),
                'payment_frequency' => 'Monthly',
                'payment_amount' => 2000,
            ])
        );
        $this->application->expenses()->save($expense2);

        $submitApp = SubmitApplication::fromModel($this->application)->toArray();

        $this->assertEquals(7, count($submitApp['expenses']));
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
