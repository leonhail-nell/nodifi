<?php

namespace Tests\Unit\Lenders\FinanceOne\Mapping;

use App\Lenders\Integrations\FinanceOne\DataTransferObjects\HouseholdExpenses;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Person;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\FinanceOne\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-FinanceOne
 * @group Lenders-FinanceOne-Mapping
 */
final class HouseholdExpenseTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_household_expenses()
    {
        $this->assertMatchesJsonSnapshot(HouseholdExpenses::fromApplication($this->application)->toArray());
    }

    /** @test */
    public function it_will_include_living_expense_percentage_if_is_shared()
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        // People
        $primary = $application->people()->save(
            Person::factory()->applicant()->create()
        );

        // People
        $secondary = $application->people()->save(
            Person::factory()->secondaryPerson()->create()
        );

        $expense = $primary->expenses()->save(
            Expense::factory()->livingExpenses()->create()
        );

        $secondary->expenses()->save($expense);

        $application->expenses()->save($expense);

        $houseHold = HouseholdExpenses::fromApplication($application)->toArray();

        $this->assertTrue($houseHold['sharesLivingExpenses']);
        $this->assertArrayHasKey('livingExpensePercentage', $houseHold);
        $this->assertSame(50, $houseHold['livingExpensePercentage']);

    }

    /** @test */
    public function it_will_exclude_living_expense_percentage_if_not_shared()
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        // People
        $primary = $application->people()->save(
            Person::factory()->applicant()->create()
        );

        $expense = $primary->expenses()->save(
            Expense::factory()->livingExpenses()->create()
        );

        $application->expenses()->save($expense);

        $houseHold = HouseholdExpenses::fromApplication($application)->toArray();

        $this->assertFalse($houseHold['sharesLivingExpenses']);
        $this->assertArrayNotHasKey('livingExpensePercentage', $houseHold);
    }

    /** @test */
    public function it_maps_the_household_expense_even_without_living_expenses()
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        $primary = $application->people()->save(
            Person::factory()->applicant()->create()
        );

        $primary->expenses()->save(
            Expense::factory()->mortgageInvestment()->create()
        );

        $this->assertEmpty($application->expenses->first->isLivingExpenses());
        $this->assertEquals('0.00', HouseholdExpenses::fromApplication($application)->toArray()['livingExpenses']);
    }
}
