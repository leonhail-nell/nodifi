<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Actions\Users\GetAccessibleUsers;
use App\Enums\FinancialMethod;
use App\Enums\Quote\AssetType;
use App\Enums\Quote\ElectricVehicle;
use App\Enums\Quote\TermRequested;
use App\Enums\YesNo;
use App\Models\Application\QuoteSetting;
use App\Nodifi\Enum\Values\Condition;
use App\Nodifi\Enum\Values\CreditStatus;
use App\Nodifi\Enum\Values\EmploymentJobStatus;
use App\Nodifi\Enum\Values\IncomeVerificationMethod;
use App\Nodifi\Enum\Values\LoanProduct;
use App\Nodifi\Enum\Values\PaymentTerm;
use App\Nodifi\Enum\Values\ResidentialSituation;
use App\Nodifi\Enum\Values\SaleType;
use DateTimeInterface;

class EditQuote
{
    public function __construct(private GetAccessibleUsers $getAccessibleUsers) {}

    /**
     * @return \Spatie\LaravelData\DataCollection<array-key, \App\Data\Quotes\ResultData>
     */
    public function __invoke(
        QuoteSetting $quoteSetting,
        ?string $name = null,
        ?string $description = null,
        ?LoanProduct $loanProduct = null,
        ?float $amountRequired = null,
        ?float $balloonRequested = null,
        ?FinancialMethod $balloonMethod = null,
        ?float $balloonPercentage = null,
        ?TermRequested $termRequested = null,
        ?AssetType $assetType = null,
        ?string $subAssetType = null,
        ?ElectricVehicle $electricVehicle = null,
        ?Condition $assetCondition = null,
        ?string $vehicleYear = null,
        ?SaleType $saleType = null,
        ?ResidentialSituation $residentialStatus = null,
        ?DateTimeInterface $termCurrentResidential = null,
        ?EmploymentJobStatus $employmentType = null,
        ?DateTimeInterface $termCurrentEmployment = null,
        ?CreditStatus $creditHistory = null,
        ?bool $propertyOwner = null,
        ?bool $previousBankrupt = null,
        ?float $vehiclePurchasePrice = null,
        ?int $deposit = null,
        ?int $payoutAmount = null,
        ?string $creditScoreRange = null,
        ?DateTimeInterface $dateOfBirth = null,
        ?string $customerDiscountRate = null,
        ?string $requestedBrokerFee = null,
        ?float $brokerageAmount = null,
        ?string $brokerageMethod = null,
        ?string $abnRegisteredTerm = null,
        ?string $gstRegisteredTerm = null,
        ?string $nvic = null,
        ?IncomeVerificationMethod $businessIncomeVerificationMethod = null,
        ?PaymentTerm $paymentTerms = null,
        ?float $tradeInValue = null,
        ?string $preferredRate = null,
        ?string $assetBroker = null,
    ) {
        $quoteSetting->forceFill([
            'name' => $name,
            'description' => $description,
            'loan_product' => $loanProduct,
            'amount_required' => $amountRequired,
            'balloon_requested' => $balloonRequested,
            'balloon_method' => $balloonMethod,
            'balloon_percentage' => $balloonPercentage,
            'term_requested' => $termRequested?->value,
            'asset_type' => $assetType?->value,
            'sub_asset_type' => $subAssetType,
            'electric_vehicle' => $electricVehicle?->value,
            'vehicle_condition' => $assetCondition?->value,
            'vehicle_year' => $vehicleYear,
            'vendor_type' => $saleType?->value,
            'residential_status' => $residentialStatus?->value,
            'term_current_employment' => $termCurrentEmployment,
            'term_previous_employment' => '0',
            'term_current_residential' => $termCurrentResidential,
            'employment_type' => $employmentType?->value,
            'credit_history' => $creditHistory?->value,
            'property_owner' => is_bool($propertyOwner) ? YesNo::fromBooleanValue($propertyOwner)->value : null,
            'previous_bankrupt' => is_bool($previousBankrupt) ? YesNo::fromBooleanValue($previousBankrupt)->value : YesNo::No->value,
            'vehicle_purchase_price' => $vehiclePurchasePrice,
            'deposit' => $deposit,
            'payout_amount' => $payoutAmount,
            'credit_score_range' => $creditScoreRange,
            'date_of_birth' => $dateOfBirth,
            'customer_discount_rate' => $customerDiscountRate,
            'requested_broker_fee' => $requestedBrokerFee,
            'brokerage_amount' => $brokerageAmount,
            'brokerage_method' => $brokerageMethod,
            'abn_registered_term' => $abnRegisteredTerm,
            'gst_registered_term' => $gstRegisteredTerm,
            'requested_writing_rate' => $preferredRate,
            'nvic' => $nvic,
            'business_income_verification_method' => $businessIncomeVerificationMethod?->value,
            'payment_terms' => $paymentTerms,
            'trade_value' => $tradeInValue,
            'asset_broker' => $assetBroker,
        ])->save();

        return $quoteSetting;
    }
}
