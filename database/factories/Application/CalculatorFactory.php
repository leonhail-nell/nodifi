<?php

namespace Database\Factories\Application;

use App\Calculators\Data\Bas\BasCalculatorInput;
use App\Calculators\Data\Bas\FiscalQuarter;
use App\Calculators\Enums\CalculatorType;
use App\Models\Application\Application;
use App\Nodifi\Money\Money;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Calculator>
 */
class CalculatorFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'type' => CalculatorType::BusinessActivityStatement,
            'application_id' => Application::factory(),
            'input' => new BasCalculatorInput(
                name: 'Happy Hogan',
                description: "This is a test of the ship's navigation computer.",
                fiscalQuarters: FiscalQuarter::collection([
                    new FiscalQuarter(
                        endDate: CarbonImmutable::parse('2023-06-30'),
                        totalSalesExGst: Money::make(1_000_000),
                        gstOnSales: Money::make(100_000),
                        totalPurchasesExGst: Money::make(100_000),
                        gstOnPurchases: Money::make(10_000),
                        adjustments: Money::make(1_000),
                        salariesAndWages: Money::make(250_000),
                    ),
                ])
            ),
        ];
    }
}
