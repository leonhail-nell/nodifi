<?php

namespace Tests\Unit;

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Nodifi\Support\SumOfExpenses;
use Tests\TenantedTestCase;

class SumOfExpensesTest extends TenantedTestCase
{
    protected $applicationWithExpenses;

    protected $applicationWithoutExpenses;

    protected function setUp(): void
    {
        parent::setUp();

        $this->applicationWithoutExpenses = Application::factory()->create();
        $this->applicationWithExpenses = Application::factory()->create();

        $this->applicationWithExpenses->expenses()->saveMany([
            Expense::factory()->boarder()->make(),
            Expense::factory()->renterAgent()->make(),
            Expense::factory()->renterPrivate()->make(),
            Expense::factory()->mortgageInvestment()->make(),
            Expense::factory()->livingExpenses()->make(),
            Expense::factory()->employerProvided()->make(),
            Expense::factory()->otherAssetLoan()->make(),
            Expense::factory()->unsecuredPersonalLoan()->make(),
            Expense::factory()->otherExpense()->make(),
            Expense::factory()->creditCard()->make(),
            Expense::factory()->fuelCard()->make(),
            Expense::factory()->carLoan()->make(),
            Expense::factory()->lineOfCreditSecured()->make(),
        ]);
    }

    /** @test */
    public function it_handles_no_input()
    {
        $this->assertSame(0.0, SumOfExpenses::make($this->applicationWithoutExpenses->expenses)->monthlyHouseholdExpenses());
        $this->assertSame(0.0, SumOfExpenses::make($this->applicationWithoutExpenses->expenses)->monthlyAccommodationExpenses());
    }

    /** @test */
    public function it_returns_sum_of_monthly_accommodation_expenses()
    {
        $this->assertSame(8955.66, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyAccommodationExpenses());
    }

    /** @test */
    public function it_returns_sum_of_monthly_household_expenses(): void
    {
        $this->assertSame(9955.66, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyHouseholdExpenses());
    }

    /** @test */
    public function it_returns_sum_of_monthly_living_expenses(): void
    {
        $this->assertSame(1000.0, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyLivingExpenses());
    }

    /** @test */
    public function it_fails_when_calculating_incorrect_sum_of_monthly_property_expenses(): void
    {
        $this->assertNotSame(8666.67, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyPropertyExpenses());
    }

    /** @test */
    public function it_returns_sum_of_monthly_property_expenses(): void
    {
        $this->assertSame(10666.67, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyPropertyExpenses());
    }

    /** @test */
    public function it_returns_sum_of_monthly_asset_expenses(): void
    {
        $this->assertSame(3567.0, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyAssetExpenses());
    }

    /** @test */
    public function it_returns_sum_of_monthly_unsecured_expenses(): void
    {
        $this->assertSame(1950.0, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyUnsecuredExpenses());
    }

    /** @test */
    public function it_returns_sum_of_monthly_card_expenses(): void
    {
        $this->assertSame(10193.33, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyCardsExpenses());
    }

    /** @test */
    public function it_returns_sum_of_monthly_other_expenses(): void
    {
        $this->assertSame(130.0, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyOtherExpenses());
    }

    /** @test */
    public function it_returns_sum_of_monthly_financial_expenses(): void
    {
        $this->assertSame(26507.0, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyFinancialExpenses());
    }

    /** @test */
    public function it_returns_sum_of_monthly_total_expenses(): void
    {
        $this->assertSame(36462.66, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyTotalExpenses());
    }
}
