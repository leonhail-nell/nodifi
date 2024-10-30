<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\Data\Data;
use App\Enums\ProductType;
use App\Enums\Purchases\VendorType;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\AssetTypeOtherEquipment;
use App\Enums\Quote\BrokerageMethod;
use App\Enums\Quote\ElectricVehicle;
use App\Enums\Quote\TermRequested;
use App\Enums\YesNo;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\FuelType;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Optional;

final class UpdateQuoteSettingData extends Data
{
    public function __construct(
        public readonly Optional|string|null $user_id,
        public readonly Optional|string|null $quote_type,
        public readonly Optional|string|null $name,
        public readonly Optional|string|null $description,
        public readonly Optional|ProductType|null $product_type,
        public readonly Optional|string|null $loan_product,
        public readonly Optional|float|null $amount_required,
        public readonly Optional|float|null $balloon_requested,
        public readonly Optional|string|null $term_requested,
        public readonly Optional|string|null $asset_type,
        public readonly Optional|string|null $sub_asset_type,
        public readonly Optional|string|null $electric_vehicle,
        public readonly Optional|string|null $vehicle_condition,
        public readonly Optional|string|null $vehicle_year,
        public readonly Optional|float|null $vehicle_purchase_price,
        public readonly Optional|string|null $nvic,
        public readonly Optional|string|null $vendor_type,
        public readonly Optional|string|null $deposit,
        public readonly Optional|string|null $payout_amount,
        public readonly Optional|string|null $trade_value,
        public readonly Optional|string|null $asset_broker,
        public readonly Optional|float|null $brokerage_amount,
        public readonly Optional|string|null $brokerage_method,
        public readonly Optional|string|null $requested_writing_rate,
        public readonly Optional|string|null $requested_broker_fee,
        public readonly Optional|string|null $customer_discount_rate,
        public readonly Optional|string|null $residential_status,
        public readonly Optional|string|null $term_current_residential,
        public readonly Optional|string|null $employment_type,
        public readonly Optional|string|null $term_current_employment,
        public readonly Optional|string|null $credit_history,
        public readonly Optional|string|null $credit_score_range,
        public readonly Optional|string|null $property_owner,
        public readonly Optional|string|null $previous_bankrupt,
        public readonly Optional|string|null $date_of_birth,
        public readonly Optional|bool|null $template,
        public readonly Optional|string|null $business_income_verification_method,
        public readonly Optional|string|null $abn_registered_term,
        public readonly Optional|string|null $gst_registered_term,
        public readonly Optional|string|null $payment_terms,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return match (true) {
            $application->applicant_type?->isPerson() => match (true) {
                $application->isCommercial() => self::fromIndividualCommercialApplication($application),
                default => self::fromIndividualConsumerApplication($application),
            },
            default => self::fromBusinessCommercialApplication($application),
        };
    }

    public static function fromIndividualConsumerApplication(Application $application): self
    {
        return self::defaultOptional([
            // Common.
            'template' => false,
            'product_type' => LoanType::tryFromNull($application->loan?->loan_type)?->isAssetFinance()
                ? ProductType::Secured
                : ProductType::Unsecured,
            'loan_product' => LoanProduct::consumerAsset()->value,
            'balloon_requested' => 0.0,
            'requested_broker_fee' => '0',
            'customer_discount_rate' => (string) ($application->owner->userSetting->locked_discount ?? '0'),
            'asset_broker' => YesNo::fromBooleanValue($application->owner?->userSetting?->asset_broker)?->value
                ?: YesNo::No->value,
            'term_requested' => TermRequested::tryFromNull($application->loan?->requested_term_months)->value
                ?? (string) TermRequested::TERM_48_MONTHS->value,

            // From security.
            ...self::fromPurchase($application
                ->purchases
                ->sortByDesc('created_at')
                ->first()
            )->toArray(),

            // From applicant.
            ...self::fromPerson($application->primaryApplicant())->toArray(),
        ]);
    }

    public static function fromIndividualCommercialApplication(Application $application): self
    {
        return self::defaultOptional([
            // Common.
            'template' => false,
            'product_type' => LoanType::tryFrom($application->loan?->loan_type)?->isAssetFinance()
                ? ProductType::Secured
                : ProductType::Unsecured,
            'loan_product' => LoanProduct::commercialAsset(),
            'balloon_requested' => 0.0,
            'brokerage_amount' => 0.0,
            'brokerage_method' => BrokerageMethod::Dollar->value,
            'requested_writing_rate' => '0',
            'requested_broker_fee' => '0',
            'asset_broker' => YesNo::fromBooleanValue($application->owner?->userSetting?->asset_broker)?->value
                ?: YesNo::No->value,
            'term_requested' => TermRequested::tryFromNull($application->loan?->requested_term_months)?->value
                ?: (string) TermRequested::TERM_48_MONTHS->value,

            // From security.
            ...self::fromPurchase($application
                ->purchases
                ->sortByDesc('created_at')
                ->first()
            )->toArray(),

            // From applicant.
            ...self::fromPerson($application->primaryApplicant())->toArray(),

            // Commercial specific fields.
            'payment_terms' => PaymentTerm::inAdvance()->value,
            'business_income_verification_method' => IncomeVerificationMethod::selfDeclaration()->value,
            'abn_registered_term' => Date::now()->format('Y-m-d'),
            'gst_registered_term' => Date::now()->format('Y-m-d'),
            'employment_type' => EmploymentJobStatus::selfEmployedSoleTrader()->value,
        ]);
    }

    public static function fromBusinessCommercialApplication(Application $application): self
    {
        return self::defaultOptional([
            // Common.
            'template' => false,
            'product_type' => LoanType::tryFrom($application->loan?->loan_type)?->isAssetFinance()
                ? ProductType::Secured
                : ProductType::Unsecured,
            'loan_product' => LoanProduct::commercialAsset(),
            'balloon_requested' => 0.0,
            'brokerage_amount' => 0.0,
            'brokerage_method' => BrokerageMethod::Dollar->value,
            'requested_writing_rate' => '0',
            'requested_broker_fee' => '0',
            'asset_broker' => YesNo::fromBooleanValue($application->owner?->userSetting?->asset_broker)?->value
                ?: YesNo::No->value,
            'term_requested' => TermRequested::tryFromNull($application->loan?->requested_term_months)?->value
                ?: (string) TermRequested::TERM_48_MONTHS->value,

            // From security.
            ...self::fromPurchase($application
                ->purchases
                ->sortByDesc('created_at')
                ->first()
            )->toArray(),

            // From applicant.
            ...self::fromBusiness($application->primaryBusiness())->toArray(),

            // Commercial specific fields.
            'payment_terms' => PaymentTerm::inAdvance()->value,
            'employment_type' => EmploymentJobStatus::selfEmployedCompany()->value,
        ]);
    }

    public static function fromPurchase(?Purchase $purchase): self
    {
        return self::defaultOptional([
            'asset_type' => Kinds\Purchase::purchase()->value === $purchase?->kind?->parent?->id
                ? $purchase->kind->name ?? AssetType::OtherEquipment->value
                : $purchase->kind->parent->name ?? AssetType::OtherEquipment->value,
            'sub_asset_type' => Kinds\Purchase::purchase()->value === $purchase?->kind?->parent?->id
                ? null
                : $purchase->kind->value ?? AssetTypeOtherEquipment::OtherNotListed->value,
            'electric_vehicle' => ElectricVehicle::fromFuelType(FuelType::tryFromNull($purchase?->fuel_type))->value,
            'amount_required' => (int) ($purchase?->required_loan_amount ?: 0),
            'vehicle_condition' => $purchase?->condition ?: Condition::new()->value,
            'vehicle_year' => $purchase?->year_of_manufacture ?: Date::now()->format('Y'),
            'vehicle_purchase_price' => $purchase?->purchase_price,
            'nvic' => $purchase?->nvic,
            'vendor_type' => SaleType::fromVendorType(VendorType::tryFromNull($purchase?->vendor_type)) ?: SaleType::dealer()->value,
            'deposit' => $purchase?->cash_deposit,
            'payout_amount' => (int) ($purchase?->payout_amount ?: 0),
            'trade_value' => (int) ($purchase?->trade_in_amount ?: 0),
        ]);
    }

    public static function fromPerson(?Person $person): self
    {
        return self::defaultOptional([
            'residential_status' => $person?->current_occupancy?->residential_situation
                ?: ResidentialSituation::renterAgent()->value,
            'employment_type' => $person?->current_employment?->employment_job_status
                ?: EmploymentJobStatus::fullTime()->value,
            'credit_history' => $person?->credit_status ?: CreditStatus::noInfringements()->value,
            'credit_score_range' => $person?->comprehensive_credit_score,
            'property_owner' => filled($person)
                ? YesNo::fromBooleanValue($person->ownsProperty())?->value
                : YesNo::No->value,
            'previous_bankrupt' => $person?->previous_bankrupt
                ?: YesNo::No->value,
            'date_of_birth' => $person?->date_of_birth?->format('Y-m-d'),
        ]);
    }

    public static function fromBusiness(?Business $business): self
    {
        return self::defaultOptional([
            'abn_registered_term' => $business?->date_registered_abn?->format('Y-m-d')
                ?: Date::now()->format('Y-m-d'),
            'gst_registered_term' => filled($business?->date_registered_gst) && YesNo::tryFromNull($business->gst_registered)?->toBoolean()
                ? $business->date_registered_gst->format('Y-m-d')
                : null,
            'residential_status' => ResidentialSituation::renterAgent()->value,
            'employment_type' => EmploymentJobStatus::fullTime()->value,
            'credit_history' => CreditStatus::noInfringements()->value,
            'credit_score_range' => null,
            'property_owner' => YesNo::No->value,
            'previous_bankrupt' => YesNo::No->value,
            'business_income_verification_method' => IncomeVerificationMethod::tryFromNull($business?->incomes->first()?->income_verification_method)
                ?: IncomeVerificationMethod::fullDocumentation()->value,
            ...self::fromPerson($business?->directors->first()?->child)->toArray(),
        ]);
    }
}
