<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Loan;
use App\Models\Application\Expense;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class LoanTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_loan()
    {
        $this->assertMatchesJsonSnapshot(Loan::fromLoan($this->application->loan)->toArray());
    }

    /** @test */
    public function it_correctly_computes_repayment_capacity()
    {
        $this->application->primaryApplicant()->incomes->reject->isPrevious()->first()->update([
            'net_monthly_amount' => 15000,
        ]);

        $this->application->primaryApplicant()->incomes->reject->isPrevious()->last()->update([
            'net_monthly_amount' => 25000,
        ]);

        $this->application->primaryApplicant()->expenses()->delete();

        $this->application->primaryApplicant()->expenses()->save(Expense::factory()->create([
            'payment_amount' => 5000,
            'payment_frequency' => 'Monthly',
        ]));

        $this->application->primaryApplicant()->expenses()->save(Expense::factory()->create([
            'payment_amount' => 3500,
            'payment_frequency' => 'Monthly',
        ]));

        $this->application->primaryApplicant()->expenses()->save(Expense::factory()->create([
            'payment_amount' => 4800,
            'payment_frequency' => 'Monthly',
        ]));

        $loan = Loan::fromLoan($this->application->loan)->toArray();

        $this->assertEquals(26700, $loan['repaymentCapacity']);
    }
}
