<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Liability;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability\CreditFacilities;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class CreditFacilitiesTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_credit_facility_liability()
    {
        $person = $this->application->primaryApplicant();

        $person->liabilities()->delete();

        $liability = $person->liabilities()->save(
            Liability::factory()->creditCard()->create()
        );

        // Expenses
        $expense = $person->expenses()->save(
            Expense::factory()->creditCard()->create()
        );

        $this->application->expenses()->save($expense);

        $liability->expenses()->save($expense);

        $this->assertMatchesJsonSnapshot(
            CreditFacilities::fromLiability($this->application->primaryApplicant()->liabilities->first())->toArray()
        );

    }
}
