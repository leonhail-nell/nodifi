<?php

declare(strict_types=1);

namespace App\Data\Quotes;

use App\Enums\Quote\AssetType;
use App\Enums\YesNo;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use DateTimeImmutable;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class QuoteSettingDetailedData extends Data implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function __construct(
        public string $id,
        public string $user,
        public string $name,
        public string $description,
        public string $loanProduct,
        public AssetType $assetType,
        public string $assetSubType,
        public string $vendorType,
        public string $vehicleCondition,
        public string $nvic,
        public string $vehicleYear,
        public float $vehiclePurchasePrice,
        public float $deposit,
        public float $tradeValue,
        public float $payoutAmount,
        public float $amountRequired,
        public float $balloonRequested,
        public string $termRequested,
        public string $paymentTerms,
        public ?string $dateOfBirth,
        public EmploymentJobStatus $employmentType,
        public ResidentialSituation $residentialStatus,
        public ?bool $propertyOwner,
        public CreditStatus $creditDefaults,
        public ?bool $previousBankrupt,
        public string $creditScore,
        public string $requestedBrokerFee,
        public string $customerRateReduction,
        public string $requestedWritingRate,
        public ?float $brokerageAmount,
        public ?string $brokerageMethod,
        public ?string $abnRegisteredTerm,
        public ?string $gstRegisteredTerm,
        public ?string $businessIncomeVerificationMethod,
        public ?string $electricVehicle,
        #[DataCollectionOf(ResultData::class)]
        public DataCollection $results,
        public ?int $template,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {
    }

    public static function fromQuoteSetting(QuoteSetting $quoteSetting): self
    {
        return new self(
            $quoteSetting->id,
            $quoteSetting->owner?->username ?: '',
            $quoteSetting->name ?: sprintf('Quote #%s', $quoteSetting->id),
            $quoteSetting->description ?: '',
            $quoteSetting->loan_product ?: '',
            AssetType::from($quoteSetting->asset_type),
            $quoteSetting->sub_asset_type ?: '',
            $quoteSetting->vendor_type ?: '',
            $quoteSetting->vehicle_condition ?: '',
            $quoteSetting->nvic ?: '',
            $quoteSetting->vehicle_year ?: '',
            $quoteSetting->vehicle_purchase_price ?: 0,
            $quoteSetting->deposit ?: 0,
            $quoteSetting->trade_value ?: 0,
            $quoteSetting->payout_amount ?: 0,
            $quoteSetting->amount_required ?: 0,
            $quoteSetting->balloon_requested ?: 0,
            $quoteSetting->term_requested ?: '',
            $quoteSetting->payment_terms ?: '',
            $quoteSetting->date_of_birth?->format('Y-m-d') ?: '',
            EmploymentJobStatus::from($quoteSetting->employment_type),
            ResidentialSituation::from($quoteSetting->residential_status),
            YesNo::from($quoteSetting->property_owner ?: 'No')->toBoolean(),
            CreditStatus::from($quoteSetting->credit_history),
            $quoteSetting->previous_bankrupt ? YesNo::from($quoteSetting->previous_bankrupt)->toBoolean() : null,
            $quoteSetting->credit_score_range ?: '',
            $quoteSetting->requested_broker_fee ?: '0',
            $quoteSetting->customer_discount_rate ?: '0',
            $quoteSetting->requested_writing_rate ?: '',
            $quoteSetting->brokerage_amount,
            $quoteSetting->brokerage_method,
            $quoteSetting->abn_registered_term ?: '',
            $quoteSetting->gst_registered_term ?: '',
            $quoteSetting->business_income_verification_method ?: '',
            $quoteSetting->electric_vehicle ?: '',
            ResultData::fromQuoteSetting($quoteSetting),
            $quoteSetting->template,
            $quoteSetting->created_at,
            $quoteSetting->updated_at
        );
    }
}
