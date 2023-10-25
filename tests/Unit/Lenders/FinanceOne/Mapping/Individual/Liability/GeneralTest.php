<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping\Individual\Liability;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\Individual\Liability\General;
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
final class GeneralTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_general_liability()
    {
        $person = $this->application->primaryApplicant();

        $person->liabilities()->delete();

        $liability = $person->liabilities()->save(
            Liability::factory()->mortgageOwner()->create()
        );

        // Expenses
        $expense = $person->expenses()->save(
            Expense::factory()->mortgageOwner()->create()
        );

        $this->application->expenses()->save($expense);

        $liability->expenses()->save($expense);

        $this->assertMatchesJsonSnapshot(
            General::fromLiability($this->application->primaryApplicant()->liabilities->first())->toArray()
        );

    }

    /** @test */
    public function it_returns_NA_if_residential_status_is_null()
    {
        $person = $this->application->primaryApplicant();

        $person->liabilities()->delete();

        $liability = $person->liabilities()->save(
            Liability::factory()->mortgageOwner()->create([
                'financial_institution' => null,
            ])
        );

        // Expenses
        $expense = $person->expenses()->save(
            Expense::factory()->mortgageOwner()->create()
        );
        $this->application->expenses()->save($expense);
        $liability->expenses()->save($expense);

        $this->assertSame('N/A', General::fromLiability($this->application->primaryApplicant()->liabilities->first())->toArray()['owedTo']);
    }

    /** @test */
    public function it_returns_correct_residential_status_if_not_null()
    {
        $person = $this->application->primaryApplicant();

        $person->liabilities()->delete();

        $liability = $person->liabilities()->save(
            Liability::factory()->mortgageOwner()->create([
                'financial_institution' => 'ANZ',
            ])
        );

        // Expenses
        $expense = $person->expenses()->save(
            Expense::factory()->mortgageOwner()->create()
        );
        $this->application->expenses()->save($expense);
        $liability->expenses()->save($expense);

        $this->assertSame('ANZ', General::fromLiability($this->application->primaryApplicant()->liabilities->first())->toArray()['owedTo']);
    }
}
