<?php

namespace Tests\Unit;

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Nodifi\Support\SumOfExpenses;
use Tests\TenantedTestCase;

class SumOfExpensesTest extends TenantedTestCase
{
    /**
     * @test
     */
    public function it_handles_no_input()
    {
        $application = Application::factory()->create();

        $this->assertSame(0.0, SumOfExpenses::make($application->expenses)->monthlyHouseholdExpenses());
        $this->assertSame(0.0, SumOfExpenses::make($application->expenses)->monthlyAccommodationExpenses());
    }

    /**
     * @test
     */
    public function it_returns_sum_of_monthly_accommodation_expenses()
    {
        $application = Application::factory()->create();

        $application->expenses()->save(
            Expense::factory()->boarder()->make()
        );

        $application->expenses()->save(
            Expense::factory()->renterAgent()->make()
        );

        $application->expenses()->save(
            Expense::factory()->renterPrivate()->make()
        );

        $this->assertSame(3608.33, SumOfExpenses::make($application->expenses)->monthlyAccommodationExpenses());
    }

    /**
     * @test
     */
    public function it_returns_sum_of_monthly_household_expenses(): void
    {
        $application = Application::factory()->create();

        $application->expenses()->save(
            Expense::factory()
                ->livingExpenses()
                ->make()
        );

        $application->expenses()->save(
            Expense::factory()->boarder()->make()
        );

        $application->expenses()->save(
            Expense::factory()->renterAgent()->make()
        );

        $application->expenses()->save(
            Expense::factory()->renterPrivate()->make()
        );

        $this->assertSame(4608.33, SumOfExpenses::make($application->expenses)->monthlyHouseholdExpenses());
    }
}
