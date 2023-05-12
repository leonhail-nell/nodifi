<?php

namespace Tests\Unit\BidDocs;

use App\Models\Application\Application;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds\Expense as ExpenseKind;
use App\Nodifi\Enum\Values\Frequency;
use App\Traits\BidPDF;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\TenantedTestCase;

class ExpenseDataTest extends TenantedTestCase
{
    use BidPDF,MatchesSnapshots;

    /** @test */
    public function it_returns_correctly_the_expenses()
    {
        $application = Application::factory()->create();

        $application->expenses()->save(
            Expense::factory()
                ->livingExpenses()
                ->make()
        );

        $application->expenses()->save(
            Expense::factory()
                ->renterAgent()
                ->make()
        );

        $application->expenses()->save(
            Expense::factory()
                ->fuelCard()
                ->make()
        );

        $this->assertMatchesJsonSnapshot($this->getExpenses($application));
    }

    /** @test */
    public function it_correctly_gets_the_living_expenses()
    {
        $application = Application::factory()->create();

        $application->expenses()->save(
            Expense::factory()->make([
                'kind_id' => (string) ExpenseKind::livingExpenses(),
                'living_food_and_clothing' => 650,
                'living_transport' => 200,
                'living_utilities_and_rates' => 890,
                'living_lifestyle' => 0,
                'living_tv_and_communications' => 0,
                'living_child_care_fees' => 560,
                'living_family_maintenance' => 123,
                'living_insurance' => 100,
                'living_education' => 100,
                'living_other_living_expenses' => null,
            ])
        );

        $data = $this->getExpenses($application);

        $this->assertSame('Food & Clothing', $data[0]['Type']);
        $this->assertSame('$650.00', $data[0]['Amount']);

        $this->assertSame('Transport', $data[1]['Type']);
        $this->assertSame('$200.00', $data[1]['Amount']);

        $this->assertSame('Utilities & Rates', $data[2]['Type']);
        $this->assertSame('$890.00', $data[2]['Amount']);

        $this->assertSame('Lifestyle', $data[3]['Type']);
        $this->assertSame('$0.00', $data[3]['Amount']);

        $this->assertSame('Tv & Communications', $data[4]['Type']);
        $this->assertSame('$0.00', $data[4]['Amount']);

        $this->assertSame('Child Care Fees', $data[5]['Type']);
        $this->assertSame('$560.00', $data[5]['Amount']);

        $this->assertSame('Family Maintenance', $data[6]['Type']);
        $this->assertSame('$123.00', $data[6]['Amount']);

        $this->assertSame('Insurance', $data[7]['Type']);
        $this->assertSame('$100.00', $data[7]['Amount']);

        $this->assertSame('Education', $data[8]['Type']);
        $this->assertSame('$100.00', $data[8]['Amount']);

        $this->assertSame('Other Expenses', $data[9]['Type']);
        $this->assertSame('$0.00', $data[9]['Amount']);
    }

    /** @test */
    public function it_correctly_gets_the_rent_expenses()
    {
        $application = Application::factory()->create();

        $application->expenses()->save(
            Expense::factory()
                ->livingExpenses()
                ->make()
        );

        $application->expenses()->save(
            Expense::factory()
                ->make([
                    'kind_id' => (string) ExpenseKind::renterAgent(),
                    'payment_frequency' => (string) Frequency::fortnightly(),
                    'payment_amount' => 800,
                ])
        );

        $application->expenses()->save(
            Expense::factory()
                ->make([
                    'kind_id' => (string) ExpenseKind::renterPrivate(),
                    'payment_frequency' => (string) Frequency::monthly(),
                    'payment_amount' => 5000,
                ])
        );

        $data = $this->getExpenses($application);

        $this->assertSame('Renter - Agent', $data[10]['Type']);
        $this->assertSame('$1,733.33', $data[10]['Amount']);

        $this->assertSame('Renter - Private', $data[11]['Type']);
        $this->assertSame('$5,000.00', $data[11]['Amount']);
    }

    /** @test */
    public function it_correctly_gets_the_card_expenses()
    {
        $application = Application::factory()->create();

        $application->expenses()->save(
            Expense::factory()
                ->livingExpenses()
                ->make()
        );

        $application->expenses()->save(
            Expense::factory()
                ->make([
                    'kind_id' => (string) ExpenseKind::fuelCard(),
                    'payment_frequency' => (string) Frequency::daily(),
                    'payment_amount' => 1234,
                ])
        );

        $application->expenses()->save(
            Expense::factory()
                ->make([
                    'kind_id' => (string) ExpenseKind::creditCard(),
                    'payment_frequency' => (string) Frequency::fortnightly(),
                    'payment_amount' => 8500,
                ])
        );

        $data = $this->getExpenses($application);

        $this->assertSame('Fuel Card', $data[10]['Type']);
        $this->assertSame('$37,534.17', $data[10]['Amount']);

        $this->assertSame('Credit Card', $data[11]['Type']);
        $this->assertSame('$18,416.67', $data[11]['Amount']);
    }

    /** @test */
    public function it_correctly_gets_the_monthly_total()
    {
        $application = Application::factory()->create();

        $application->expenses()->save(
            Expense::factory()
                ->livingExpenses()
                ->make()
        );

        $application->expenses()->save(
            Expense::factory()
                ->renterAgent()
                ->make()
        );

        $application->expenses()->save(
            Expense::factory()
                ->fuelCard()
                ->make()
        );

        $data = $this->getExpenses($application);

        $this->assertSame('$8,593.33', $data['Monthly Total']);
    }
}
