<?php

namespace Database\Factories\Application;

use App\Enums\FinancialMethod;
use App\Enums\ProductType;
use App\Enums\QuoteType;
use App\Enums\YesNo;
use App\Models\Application\Quote;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

class QuoteSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'balloon_method' => FinancialMethod::Dollar,
            'user_id' => 1,
            'active' => 1,
        ];
    }

    public function application(): self
    {
        return $this->state([
            'quote_type' => QuoteType::Application,
        ]);
    }

    public function consumerAsset()
    {
        return $this->state(fn () => [
            'loan_product' => (string) LoanProduct::consumerAsset(),
        ]);
    }

    public function commercialAsset()
    {
        return $this->state(fn () => [
            'loan_product' => (string) LoanProduct::commercialAsset(),
        ]);
    }

    public function forJetski()
    {
        return $this->state(fn () => [
            'name' => 'Gary\'s quote for a Jetski.',
            'loan_product' => (string) LoanProduct::consumerAsset(),
            'amount_required' => 4000,
            'term_requested' => 24,
            'balloon_requested' => 200,
            'asset_type' => 'Leisure Goods',
            'sub_asset_type' => 'Jetski',
            'vendor_type' => (string) SaleType::dealer(),
            'vehicle_condition' => Condition::new(),
            'vehicle_year' => 2022,
            'residential_status' => (string) ResidentialSituation::mortgageOwnerOccupied(),
            'term_current_residential' => Date::parse('2023-04-20'),
            'property_owner' => YesNo::Yes->value,
            'employment_type' => (string) EmploymentJobStatus::fullTime(),
            'term_current_employment' => Date::parse('2022-04-01'),
            'credit_history' => (string) CreditStatus::noInfringements(),
            'requested_broker_fee' => 100,
            'previous_bankrupt' => YesNo::No->value,
            'credit_score_range' => 700,
            'customer_discount_rate' => 0,
            'date_of_birth' => Date::parse('1994-06-24'),
        ]);
    }

    public function secured(): self
    {
        return $this->state([
            'product_type' => ProductType::Secured,
        ]);
    }

    public function standalone(): self
    {
        return $this->state([
            'quote_type' => QuoteType::Standalone,
        ]);
    }

    public function unsecured(): self
    {
        return $this->state([
            'product_type' => ProductType::Unsecured,
        ]);
    }

    public function withQuote()
    {
        return $this->afterCreating(
            fn (QuoteSetting $model) => $model->quote()->save(
                Quote::factory()->withResult()->create()
            )
        );
    }
}
