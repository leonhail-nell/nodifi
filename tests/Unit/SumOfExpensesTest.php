<?php

namespace Tests\Unit;

use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Models\Application\Liability;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Support\FinancialObjects\FinancialObject;
use App\Nodifi\Support\SumOfExpenses;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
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

    public static function dataProviderItFiltersOutToBePaidOutExpenses(): iterable
    {
        yield 'not to be paid out expenses' => [YesNo::No, 4_000.00];

        yield 'to be paid out expenses' => [YesNo::Yes, 2_000.00];
    }

    #[Test]
    public function it_handles_no_input(): void
    {
        $this->assertSame(0.0, SumOfExpenses::make($this->applicationWithoutExpenses->expenses)->monthlyHouseholdExpenses());
        $this->assertSame(0.0, SumOfExpenses::make($this->applicationWithoutExpenses->expenses)->monthlyAccommodationExpenses());
    }

    #[Test]
    public function it_returns_sum_of_monthly_accommodation_expenses(): void
    {
        $this->assertSame(8955.66, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyAccommodationExpenses());
    }

    #[Test]
    public function it_returns_sum_of_monthly_household_expenses(): void
    {
        $this->assertSame(9955.66, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyHouseholdExpenses());
    }

    #[Test]
    public function it_returns_sum_of_monthly_living_expenses(): void
    {
        $this->assertSame(1000.0, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyLivingExpenses());
    }

    #[Test]
    public function it_fails_when_calculating_incorrect_sum_of_monthly_property_expenses(): void
    {
        $this->assertNotSame(8666.67, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyPropertyExpenses());
    }

    #[Test]
    public function it_returns_sum_of_monthly_property_expenses(): void
    {
        $this->assertSame(10666.67, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyPropertyExpenses());
    }

    #[Test]
    public function it_returns_sum_of_monthly_asset_expenses(): void
    {
        $this->assertSame(3567.0, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyAssetExpenses());
    }

    #[Test]
    public function it_returns_sum_of_monthly_unsecured_expenses(): void
    {
        $this->assertSame(1950.0, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyUnsecuredExpenses());
    }

    #[Test]
    public function it_returns_sum_of_monthly_card_expenses(): void
    {
        $this->assertSame(10193.33, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyCardsExpenses());
    }

    #[Test]
    public function it_returns_sum_of_monthly_other_expenses(): void
    {
        $this->assertSame(130.0, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyOtherExpenses());
    }

    #[Test]
    public function it_returns_sum_of_monthly_financial_expenses(): void
    {
        $this->assertSame(26507.0, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyFinancialExpenses());
    }

    #[Test]
    public function it_returns_sum_of_monthly_total_expenses(): void
    {
        $this->assertSame(36462.66, SumOfExpenses::make($this->applicationWithExpenses->expenses)->monthlyTotalExpenses());
    }

    #[Test]
    #[DataProvider('dataProviderItFiltersOutToBePaidOutExpenses')]
    public function it_filters_out_is_to_be_paid_out_expenses(YesNo $toBePaidOut, float $expected): void
    {
        /** @var Application $application */
        $application = tap(Application::factory()->create(), function (Application $application) use ($toBePaidOut) {
            $liability = Liability::factory()
                ->creditCard()
                ->create([
                    'to_be_paid_out' => $toBePaidOut,
                ]);

            FinancialObject::from($liability)
                ->addExpense(Expense::factory()->creditCard()->create([
                    'payment_frequency' => (string) Frequency::monthly(),
                ]), $liability)
                ->attachApplication($application);

            $secondLiability = Liability::factory()
                ->creditCard()
                ->create([
                    'to_be_paid_out' => YesNo::No,
                ]);

            FinancialObject::from($secondLiability)
                ->addExpense(Expense::factory()->creditCard()->create([
                    'payment_frequency' => (string) Frequency::monthly(),
                ]), $secondLiability)
                ->attachApplication($application);
        });

        $this->assertSame($expected, SumOfExpenses::make($application->expenses, true)->monthlyCardsExpenses());
    }
}
