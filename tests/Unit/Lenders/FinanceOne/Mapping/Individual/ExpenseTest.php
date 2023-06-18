<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Expense;
use App\Models\Application\Expense as NodifiExpense;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class ExpenseTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_expenses()
    {
        $this->application->primaryApplicant()->expenses()->delete();

        $this->application->primaryApplicant()->expenses()->save(
            NodifiExpense::factory()->mortgageInvestment()->create()
        );

        $this->assertMatchesJsonSnapshot(Expense::fromExpense($this->application->primaryApplicant()->expenses()->first())->toArray());

    }
}
