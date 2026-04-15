<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\Data\Data;
use App\Enums\FinancialMethod;
use App\Enums\ProductType;
use App\Enums\Purchases\VendorType;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\BrokerageMethod;
use App\Enums\Quote\ElectricVehicle;
use App\Enums\Quote\TermRequested;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Employment;
use App\Models\Application\Occupancy;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use Carbon\CarbonInterval;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Optional;

final class UpdateQuoteSettingData extends Data
{
    public function __construct(
        public readonly Optional|string|null $abn_registered_term,
        public readonly Optional|float|null $amount_required,
        public readonly Optional|string|null $asset_broker,
        public readonly Optional|string|null $asset_type,
        public readonly Optional|float|null $balloon_requested,
        public readonly Optional|float|null $balloon_percentage,
        public readonly Optional|FinancialMethod|null $balloon_method,
        public readonly Optional|float|null $brokerage_amount,
        public readonly Optional|string|null $brokerage_method,
        public readonly Optional|string|null $business_income_verification_method,
        public readonly Optional|int|null $client_age,
        public readonly Optional|string|null $credit_history,
        public readonly Optional|string|null $credit_score_range,
        public readonly Optional|float|null $customer_discount_rate,
        public readonly Optional|string|null $date_of_birth,
        public readonly Optional|string|null $deposit,
        public readonly Optional|string|null $electric_vehicle,
        public readonly Optional|string|null $employment_type,
        public readonly Optional|string|null $gap_between_jobs,
        public readonly Optional|string|null $gst_registered_term,
        public readonly Optional|string|null $loan_product,
        public readonly Optional|string|null $nvic,
        public readonly Optional|string|null $payment_terms,
        public readonly Optional|string|null $payout_amount,
        public readonly Optional|string|null $previous_bankrupt,
        public readonly Optional|ProductType|null $product_type,
        public readonly Optional|string|null $property_owner,
        public readonly Optional|string|null $requested_broker_fee,
        public readonly Optional|string|null $requested_writing_rate,
        public readonly Optional|string|null $residential_status,
        public readonly Optional|float|null $retail_value,
        public readonly Optional|string|null $sub_asset_type,
        public readonly Optional|bool|null $template,
        public readonly Optional|string|null $term_current_employment,
        public readonly Optional|string|null $term_current_residential,
        public readonly Optional|string|null $term_previous_employment,
        public readonly Optional|string|null $term_previous_residential,
        public readonly Optional|string|null $term_requested,
        public readonly Optional|float|null $trade_in_amount,
        public readonly Optional|float|null $trade_low,
        public readonly Optional|string|null $trade_value,
        public readonly Optional|string|null $vehicle_condition,
        public readonly Optional|float|null $vehicle_purchase_price,
        public readonly Optional|string|null $vehicle_year,
        public readonly Optional|string|null $vendor_type,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return match (true) {
            $application->applicant_type?->isPerson() && $application->isConsumer() => self::fromIndividualConsumerApplication($application),
            $application->applicant_type?->isPerson() && $application->isCommercial() => self::fromIndividualCommercialApplication($application),
            default => self::fromBusinessCommercialApplication($application),
        };
    }

    public static function fromIndividualConsumerApplication(Application $application): self
    {
        $person = $application->primaryApplicant();
        $purchase = $application->purchases
            ->sortBy->created_at
            ->first();
        $currentIncome = $person?->current_employment;
        $previousEmployment = $person?->employments
            ->filter->isPrevious()
            ->sortByDesc->end_date
            ->first();
        $currentOccupancy = $person?->current_occupancy;
        $previousOccupancies = $person?->occupancies->filter->isPrevious();
        $gapBetweenJobs = ($previousEmployment?->end_date?->diffInDays(
            $currentIncome?->start_date,
            absolute: true
        ) * (1 / 7)) ?: 0;

        return new self(
            abn_registered_term: null,
            amount_required: (int) ($application->loan?->actual_required_loan_amount ?: 50000),
            asset_broker: YesNo::fromBooleanValue($application->owner?->userSetting?->asset_broker)?->value ?: YesNo::No->value,
            asset_type: self::assetType($purchase),
            balloon_requested: $application->loan?->balloon?->amount?->toFloat() ?: 0.0,
            balloon_percentage: $application->loan?->balloon?->asPercent()?->toFloat() ?: 0.0,
            balloon_method: FinancialMethod::Percentage,
            brokerage_amount: 0.0,
            brokerage_method: BrokerageMethod::Dollar->value,
            business_income_verification_method: null,
            client_age: $person?->date_of_birth?->age ?: 0,
            credit_history: (string) ($person?->credit_status ?: CreditStatus::noInfringements()->value),
            credit_score_range: (string) $person?->comprehensive_credit_score,
            customer_discount_rate: (float) ($application->owner?->userSetting?->locked_discount ?: $application->loan?->customer_discount_rate),
            date_of_birth: $person?->date_of_birth?->format('Y-m-d') ?: Date::createFromDate(2000, 1, 1)->format('Y-m-d'),
            deposit: (string) (int) ($application->purchases->sum('cash_deposit')),
            electric_vehicle: ElectricVehicle::fromFuelType(FuelType::tryFromNull($purchase?->fuel_type))->value,
            employment_type: (string) ($person?->current_employment?->employment_job_status ?: EmploymentJobStatus::fullTime()->value),
            gap_between_jobs: (string) $gapBetweenJobs,
            gst_registered_term: null,
            loan_product: (string) LoanProduct::consumerAsset(),
            nvic: $purchase?->nvic,
            payment_terms: (string) ($application->loan?->actual_payment_terms ?: PaymentTerm::inArrears()->value),
            payout_amount: (string) (int) ($application->purchases->sum('payout_amount')),
            previous_bankrupt: $person?->previous_bankrupt ?: YesNo::No->value,
            product_type: ProductType::fromApplication($application),
            property_owner: YesNo::fromBooleanValue($person?->ownsProperty())?->value ?: YesNo::No->value,
            requested_broker_fee: (string) ($application->loan?->actual_broker_fee ?: 1000),
            requested_writing_rate: (string) ($application->loan?->actual_writing_rate ?: 30),
            residential_status: (string) ($person?->current_occupancy?->residential_situation ?: ResidentialSituation::mortgageOwnerOccupied()->value),
            retail_value: (int) ($purchase?->retail_value ?: 0),
            sub_asset_type: self::subAssetType($purchase),
            template: false,
            term_current_employment: self::currentEmploymentTerm($currentIncome),
            term_current_residential: self::currentResidentialTerm($currentOccupancy),
            term_previous_employment: self::previousEmploymentTerm($currentIncome, $previousEmployment),
            term_previous_residential: self::previousResidentialTerm($currentOccupancy, $previousOccupancies),
            term_requested: (string) (TermRequested::tryFromNull($application->loan?->actual_term_months)?->value ?: TermRequested::TERM_60_MONTHS->value),
            trade_in_amount: null,
            trade_low: (int) ($purchase?->trade_low ?: 0),
            trade_value: (string) (int) ($application->purchases->sum('trade_in_amount')),
            vehicle_condition: (string) ($purchase?->condition ?: Condition::new()->value),
            vehicle_purchase_price: $application->purchases->sum('purchase_price') ?: 50000,
            vehicle_year: (string) ($purchase?->year_of_manufacture ?: Date::now()->format('Y')),
            vendor_type: (string) (SaleType::fromVendorType(VendorType::tryFrom((string) $purchase?->vendor_type))?->value ?: SaleType::dealer()->value),
        );
    }

    public static function fromIndividualCommercialApplication(Application $application): self
    {
        $person = $application->primaryApplicant();
        $purchase = $application->purchases
            ->sortBy->created_at
            ->first();
        $currentIncome = $person?->current_employment;
        $previousEmployment = $person?->employments
            ->filter->isPrevious()
            ->sortByDesc->end_date
            ->first();
        $currentOccupancy = $person?->current_occupancy;
        $previousOccupancies = $person?->occupancies->filter->isPrevious();
        $gapBetweenJobs = ($previousEmployment?->end_date?->diffInDays(
            $currentIncome?->start_date,
            absolute: true
        ) * (1 / 7)) ?: 0;

        return new self(
            abn_registered_term: $currentIncome?->self_employed_date_registered_abn?->format('Y-m-d') ?: Date::createFromDate(2000, 1, 1)->format('Y-m-d'),
            amount_required: (int) ($application->loan?->actual_required_loan_amount ?: 50000),
            asset_broker: YesNo::fromBooleanValue($application->owner?->userSetting?->asset_broker)?->value ?: YesNo::No->value,
            asset_type: self::assetType($purchase),
            balloon_requested: $application->loan?->balloon?->amount?->toFloat() ?: 0.0,
            balloon_percentage: $application->loan?->balloon?->asPercent()?->toFloat() ?: 30.0,
            balloon_method: FinancialMethod::Percentage,
            brokerage_amount: 1000.0,
            brokerage_method: BrokerageMethod::Dollar->value,
            business_income_verification_method: (string) (IncomeVerificationMethod::tryFromNull($person?->current_employment?->income_verification_method)?->value ?: IncomeVerificationMethod::fullDocumentation()->value),
            client_age: $person?->date_of_birth?->age ?: 0,
            credit_history: (string) ($person?->credit_status ?: CreditStatus::noInfringements()->value),
            credit_score_range: (string) $person?->comprehensive_credit_score,
            customer_discount_rate: (float) ($application->owner?->userSetting?->locked_discount ?: $application->loan?->customer_discount_rate),
            date_of_birth: $person?->date_of_birth?->format('Y-m-d') ?: Date::createFromDate(2000, 1, 1)->format('Y-m-d'),
            deposit: (string) (int) ($application->purchases->sum('cash_deposit')),
            electric_vehicle: ElectricVehicle::fromFuelType(FuelType::tryFromNull($purchase?->fuel_type))->value,
            employment_type: (string) EmploymentJobStatus::selfEmployedSoleTrader()->value,
            gap_between_jobs: (string) $gapBetweenJobs,
            gst_registered_term: $currentIncome?->self_employed_date_registered_gst?->format('Y-m-d') ?: Date::createFromDate(2000, 1, 1)->format('Y-m-d'),
            loan_product: (string) LoanProduct::commercialAsset(),
            nvic: $purchase?->nvic,
            payment_terms: (string) ($application->loan?->actual_payment_terms ?: PaymentTerm::inArrears()->value),
            payout_amount: (string) (int) ($application->purchases->sum('payout_amount')),
            previous_bankrupt: $person?->previous_bankrupt ?: YesNo::No->value,
            product_type: ProductType::fromApplication($application),
            property_owner: YesNo::fromBooleanValue($person?->ownsProperty())?->value ?: YesNo::No->value,
            requested_broker_fee: (string) ($application->loan?->actual_broker_fee ?: 1000),
            requested_writing_rate: (string) ($application->loan?->actual_writing_rate ?: 30),
            residential_status: (string) ($person?->current_occupancy?->residential_situation ?: ResidentialSituation::mortgageOwnerOccupied()->value),
            retail_value: (int) ($purchase?->retail_value ?: 0),
            sub_asset_type: self::subAssetType($purchase),
            template: false,
            term_current_employment: self::currentEmploymentTerm($currentIncome),
            term_current_residential: self::currentResidentialTerm($currentOccupancy),
            term_previous_employment: self::previousEmploymentTerm($currentIncome, $previousEmployment),
            term_previous_residential: self::previousResidentialTerm($currentOccupancy, $previousOccupancies),
            term_requested: (string) (TermRequested::tryFromNull($application->loan?->actual_term_months)?->value ?: TermRequested::TERM_60_MONTHS->value),
            trade_in_amount: null,
            trade_low: (int) ($purchase?->trade_low ?: 0),
            trade_value: (string) (int) ($application->purchases->sum('trade_in_amount')),
            vehicle_condition: (string) ($purchase?->condition ?: Condition::new()->value),
            vehicle_purchase_price: $application->purchases->sum('purchase_price') ?: 50000,
            vehicle_year: (string) ($purchase?->year_of_manufacture ?: Date::now()->format('Y')),
            vendor_type: (string) (SaleType::fromVendorType(VendorType::tryFrom((string) $purchase?->vendor_type))?->value ?: SaleType::dealer()->value),
        );
    }

    public static function fromBusinessCommercialApplication(Application $application): self
    {
        $business = $application->primaryBusiness();

        /** @var Person|null $person */
        $person = $business?->directors->first()?->child;

        $purchase = $application->purchases
            ->sortBy->created_at
            ->first();
        $businessIncome = $business?->incomes->first();
        $currentEmployment = $person?->current_employment;
        $previousEmployment = $person?->employments
            ->filter->isPrevious()
            ->sortByDesc->end_date
            ->first();
        $currentOccupancy = $person?->current_occupancy;
        $previousOccupancies = $person?->occupancies->filter->isPrevious();
        $gapBetweenJobs = (int) ($previousEmployment?->end_date?->diffInDays(
            $currentEmployment?->start_date,
            absolute: true
        ) * (1 / 7)) ?: 0;

        return new self(
            abn_registered_term: $business?->date_registered_abn?->format('Y-m-d') ?: Date::createFromDate(2000, 1, 1)->format('Y-m-d'),
            amount_required: (int) ($application->loan?->actual_required_loan_amount ?: 50000),
            asset_broker: YesNo::fromBooleanValue($application->owner?->userSetting?->asset_broker)?->value ?: YesNo::No->value,
            asset_type: self::assetType($purchase),
            balloon_requested: $application->loan?->balloon?->amount?->toFloat() ?: 0.0,
            balloon_percentage: $application->loan?->balloon?->asPercent()?->toFloat() ?: 30.0,
            balloon_method: FinancialMethod::Percentage,
            brokerage_amount: 1000.0,
            brokerage_method: BrokerageMethod::Dollar->value,
            business_income_verification_method: (string) (IncomeVerificationMethod::tryFromNull($businessIncome?->income_verification_method)?->value
                ?: IncomeVerificationMethod::tryFromNull($currentEmployment?->income_verification_method)?->value
                ?: IncomeVerificationMethod::fullDocumentation()->value),
            client_age: $person?->date_of_birth?->age ?: 0,
            credit_history: (string) ($person?->credit_status ?: CreditStatus::noInfringements()->value),
            credit_score_range: (string) ($person?->comprehensive_credit_score ?: 0),
            customer_discount_rate: (float) ($application->owner?->userSetting?->locked_discount ?: $application->loan?->customer_discount_rate),
            date_of_birth: $person?->date_of_birth?->format('Y-m-d') ?: Date::createFromDate(2000, 1, 1)->format('Y-m-d'),
            deposit: (string) (int) ($application->purchases->sum('cash_deposit')),
            electric_vehicle: ElectricVehicle::fromFuelType(FuelType::tryFromNull($purchase?->fuel_type))->value,
            employment_type: (string) ($application->applicant_type?->isPerson()
                ? EmploymentJobStatus::selfEmployedSoleTrader()->value
                : EmploymentJobStatus::selfEmployedCompany()->value),
            gap_between_jobs: (string) $gapBetweenJobs,
            gst_registered_term: $business?->date_registered_gst?->format('Y-m-d') ?: Date::createFromDate(2000, 1, 1)->format('Y-m-d'),
            loan_product: (string) LoanProduct::commercialAsset(),
            nvic: $purchase?->nvic,
            payment_terms: (string) ($application->loan?->actual_payment_terms ?: PaymentTerm::inArrears()->value),
            payout_amount: (string) (int) ($application->purchases->sum('payout_amount')),
            previous_bankrupt: $person?->previous_bankrupt ?: YesNo::No->value,
            product_type: ProductType::fromApplication($application),
            property_owner: YesNo::fromBooleanValue($person?->ownsProperty())?->value ?: YesNo::No->value,
            requested_broker_fee: (string) ($application->loan?->actual_broker_fee ?: 1000),
            requested_writing_rate: number_format($application->loan?->actual_writing_rate ?: 30, 2, '.', ''),
            residential_status: (string) ($person?->current_occupancy?->residential_situation ?: ResidentialSituation::mortgageOwnerOccupied()->value),
            retail_value: (int) ($purchase?->retail_value ?: 0),
            sub_asset_type: self::subAssetType($purchase),
            template: false,
            term_current_employment: self::currentEmploymentTerm($currentEmployment),
            term_current_residential: self::currentResidentialTerm($currentOccupancy),
            term_previous_employment: self::previousEmploymentTerm($currentEmployment, $previousEmployment),
            term_previous_residential: self::previousResidentialTerm($currentOccupancy, $previousOccupancies),
            term_requested: (string) (TermRequested::tryFromNull($application->loan?->actual_term_months)?->value ?: TermRequested::TERM_60_MONTHS->value),
            trade_in_amount: null,
            trade_low: (int) ($purchase?->trade_low ?: 0),
            trade_value: (string) (int) ($application->purchases->sum('trade_in_amount')),
            vehicle_condition: (string) ($purchase?->condition ?: Condition::new()->value),
            vehicle_purchase_price: $application->purchases->sum('purchase_price') ?: 50000,
            vehicle_year: (string) ($purchase?->year_of_manufacture ?: Date::now()->format('Y')),
            vendor_type: (string) (SaleType::fromVendorType(VendorType::tryFrom((string) $purchase?->vendor_type))?->value ?: SaleType::dealer()->value),
        );
    }

    private static function currentEmploymentTerm(?Employment $currentEmployment): string
    {
        return $currentEmployment?->duration->totalYears < 3
            ? ($currentEmployment?->start_date?->format('Y-m-d') ?: Date::now()->format('Y-m-d'))
            : Date::now()->format('Y-m-d');
    }

    private static function previousEmploymentTerm(?Employment $currentEmployment, ?Employment $previousEmployment): string
    {
        // The gnarly math here is to match the old indicative quote tool.
        return (string) ($currentEmployment?->duration->lessThan(CarbonInterval::years(3))
            ? (($previousEmployment?->start_date?->diffInDays($previousEmployment?->end_date, absolute: true) * (1 / 30)) ?: 0)
            : 0);
    }

    private static function currentResidentialTerm(?Occupancy $currentOccupancy): string
    {
        return ($currentOccupancy?->start_date ?: Date::now())->format('Y-m-d');
    }

    private static function previousResidentialTerm(?Occupancy $currentOccupancy, ?Collection $previousOccupancies): string
    {
        return $currentOccupancy?->duration->lessThan(CarbonInterval::years(3))
            ? (string) ($previousOccupancies?->sum(fn (Occupancy $occupancy) => $occupancy->duration_in_months) ?: 0)
            : '0';
    }

    private static function assetType(?Purchase $purchase): string
    {
        return Kinds\Purchase::purchase()->value === $purchase?->kind?->parent?->id
            ? $purchase->kind->name ?? AssetType::MotorVehicle->value
            : $purchase->kind->parent->name ?? AssetType::MotorVehicle->value;
    }

    private static function subAssetType(?Purchase $purchase): ?string
    {
        return Kinds\Purchase::purchase()->value === $purchase?->kind?->parent?->id
            ? null
            : $purchase->kind->name ?? null;
    }
}
