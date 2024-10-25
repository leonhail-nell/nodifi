<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Actions;

use App\Calculators\Actions\StoreCalculatorAction;
use App\Calculators\Enums\CalculatorType;
use App\Calculators\StructuredPayments\Enums\AmortisationCalculatorType;
use App\Enablement\Quotes\Enums\ApplicationQuoteType;
use App\Enums\ProductType;
use App\Enums\Purchases\VendorType;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\BrokerageMethod;
use App\Enums\Quote\ElectricVehicle;
use App\Enums\Quote\TermRequested;
use App\Enums\QuoteType;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final readonly class CreateApplicationQuote
{
    public function __construct(
        private StoreCalculatorAction $createCalculator,
    ) {}

    public function __invoke(Application $application, ApplicationQuoteType $type): ApplicationQuote
    {
        throw_if(
            is_null($application->owner_user_id),
            new RuntimeException('Cannot create quote for application as it is unowned.')
        );

        throw_if(
            $application->isClosed(),
            new RuntimeException('Cannot create quote for application as it is closed.')
        );

        return DB::transaction(fn () => match ($type) {
            ApplicationQuoteType::LoanCalculator => $this->createLoanCalculator($application),
            ApplicationQuoteType::LenderComparison => $this->createLenderComparison($application),
        });
    }

    private function createLenderComparison(Application $application): ApplicationQuote
    {
        $primarySecurity = $application
            ->purchases
            ->sortByDesc('created_at')
            ->first();

        $primaryApplicant = $application->primaryApplicant();

        $lenderComparison = QuoteSetting::forceCreate([
            'user_id' => $application->owner_user_id,
            'quote_type' => QuoteType::Application,
            'name' => 'Lender Comparison',
            'description' => '',
            'product_type' => $primarySecurity
                ? ProductType::Secured
                : ProductType::Unsecured,
            'loan_product' => $application->isCommercial()
                ? LoanProduct::commercialAsset()
                : LoanProduct::consumerAsset(),
            'amount_required' => (int) ($primarySecurity?->required_loan_amount ?: 0),
            'balloon_requested' => 0.0,
            'term_requested' => TermRequested::tryFromNull($application->loan?->requested_term_months)->value
                ?? (string) TermRequested::TERM_48_MONTHS->value,
            'asset_type' => Purchase::purchase()->value === $primarySecurity?->kind?->parent?->id
                ? $primarySecurity->kind->name ?? AssetType::OtherEquipment->value
                : $primarySecurity->kind->parent->name ?? AssetType::OtherEquipment->value,
            'sub_asset_type' => Purchase::purchase()->value === $primarySecurity?->kind?->parent?->id
                ? null
                : $primarySecurity->kind->value ?? null,
            'electric_vehicle' => ElectricVehicle::fromFuelType(FuelType::tryFromNull($primarySecurity?->fuel_type)),
            'vehicle_condition' => $primarySecurity?->condition,
            'vehicle_year' => $primarySecurity?->year_of_manufacture,
            'vehicle_purchase_price' => $primarySecurity?->purchase_price,
            'nvic' => $primarySecurity?->nvic,
            'vendor_type' => SaleType::fromVendorType(VendorType::tryFromNull($primarySecurity?->vendor_type)),
            'deposit' => $primarySecurity?->cash_deposit,
            'payout_amount' => (int) ($primarySecurity?->payout_amount ?: 0),
            'trade_value' => (int) ($primarySecurity?->trade_in_amount ?: 0),
            'asset_broker' => YesNo::fromBooleanValue($application->owner?->userSetting?->asset_broker ?: false),
            'brokerage_amount' => 0.0,
            'brokerage_method' => BrokerageMethod::Dollar->value,
            'requested_writing_rate' => '0',
            'requested_broker_fee' => '0',
            'customer_discount_rate' => (string) ($application->owner->userSetting->locked_discount ?? '0'),
            'residential_status' => $primaryApplicant?->current_occupancy?->residential_situation ?: ResidentialSituation::boarder()->value,
            'term_current_residential' => $primaryApplicant?->current_occupancy?->start_date,
            'employment_type' => $primaryApplicant?->current_employment?->employment_job_status ?: EmploymentJobStatus::partTime()->value,
            'term_current_employment' => $primaryApplicant?->current_employment?->start_date,
            'credit_history' => $primaryApplicant?->credit_status ?: CreditStatus::unsure()->value,
            'credit_score_range' => $primaryApplicant?->comprehensive_credit_score,
            'property_owner' => $primaryApplicant
                ? YesNo::fromBooleanValue($primaryApplicant->ownsProperty())?->value
                : YesNo::No->value,
            'previous_bankrupt' => $primaryApplicant?->previous_bankrupt,
            'date_of_birth' => $primaryApplicant?->date_of_birth,
            'template' => false,
        ]);

        return ApplicationQuote::forceCreate([
            'application_id' => $application->id,
            'lender_comparison_id' => $lenderComparison->id,
            'name' => '',
            'notes' => '',
        ]);
    }

    private function createLoanCalculator(Application $application): ApplicationQuote
    {
        $loanCalculator = $this->createCalculator->__invoke(
            type: CalculatorType::AmortisationCalculator,
            application: $application,
            input: [
                'type' => AmortisationCalculatorType::ConsumerLoan->value,
                'input' => null,
            ],
        );

        return ApplicationQuote::forceCreate([
            'application_id' => $application->id,
            'loan_calculator_id' => $loanCalculator->id,
            'name' => '',
            'notes' => '',
        ]);
    }
}
