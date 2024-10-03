<?php

namespace Database\Factories\Application;

use App\Enums\ProductType;
use App\Enums\QuoteType;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\Calculator;
use App\Models\Application\QuoteSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\ApplicationQuote>
 */
class ApplicationQuoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'name' => $this->faker->word(),
        ];
    }

    public function loanCalculator(): self
    {
        return $this->afterCreating(function (ApplicationQuote $applicationQuote) {
            $applicationQuote
                ->loanCalculator()
                ->associate(Calculator::factory()
                    ->for($applicationQuote->application)
                    ->amortisation()
                    ->create()
                )
                ->save();
        });
    }

    public function lenderComparison(): self
    {
        return $this->afterCreating(function (ApplicationQuote $applicationQuote) {
            $applicationQuote
                ->lenderComparison()
                ->associate(QuoteSetting::factory()
                    ->withQuote()
                    ->forJetski()
                    ->create([
                        'product_type' => ProductType::Secured,
                        'quote_type' => QuoteType::Application,
                    ])
                )
                ->save();
        });
    }
}
