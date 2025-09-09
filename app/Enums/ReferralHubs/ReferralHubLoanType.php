<?php

declare(strict_types=1);

namespace App\Enums\ReferralHubs;

use App\Nodifi\Enum\Values\LoanType;
use App\Nodifi\Money\Money;
use App\ReferralHubs\Data\ReferralFees\FlatFeeData;
use App\ReferralHubs\Data\ReferralFees\PercentageFeeData;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\From;
use ArchTech\Enums\Options;
use ArchTech\Enums\Values;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ReferralHubLoanType: string
{
    use From;
    use Options;
    use Values;

    case BusinessFunding = 'Business Funding';

    case CommercialAsset = 'Commercial Asset';

    case ConsumerAsset = 'Consumer Asset';

    case NovatedLease = 'Novated Lease';

    case PersonalLoan = 'Personal Loan';

    case CommercialAssetCopilot = 'Commercial Asset - Copilot';

    case CommercialAssetCopilotProcessing = 'Commercial Asset - Copilot (Processing)';

    public function isFinanceForBusiness(): bool
    {
        return match ($this) {
            self::BusinessFunding,
            self::CommercialAsset,
            self::CommercialAssetCopilot,
            self::CommercialAssetCopilotProcessing => true,
            default => false
        };
    }

    public function toLoanType(): LoanType
    {
        return match ($this) {
            self::CommercialAsset,
            self::CommercialAssetCopilot,
            self::CommercialAssetCopilotProcessing,
            self::ConsumerAsset => LoanType::assetFinance(),
            self::NovatedLease => LoanType::novatedLease(),
            default => LoanType::unsecured()
        };
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\ReferralHubs\Data\ReferralFees\FlatFeeData> $fees
     */
    public function getDefaultFlatFees(): Collection
    {
        return match ($this) {
            self::PersonalLoan => collect(config('referral-hubs.default_fees.personal_loan', []))->map(fn (array $fee) => new FlatFeeData(
                minimumNaf: Money::make($fee['minimum_naf']),
                maximumNaf: Money::makeWhen($fee['maximum_naf']),
                feePaid: Money::make($fee['fee_paid']),
            )),
            self::NovatedLease => collect(config('referral-hubs.default_fees.novated_lease', []))->map(fn (array $fee) => new FlatFeeData(
                minimumNaf: Money::make($fee['minimum_naf']),
                maximumNaf: Money::makeWhen($fee['maximum_naf']),
                feePaid: Money::make($fee['fee_paid']),
            )),
            self::BusinessFunding => collect(config('referral-hubs.default_fees.business_funding', []))->map(fn (array $fee) => new FlatFeeData(
                minimumNaf: Money::make($fee['minimum_naf']),
                maximumNaf: Money::makeWhen($fee['maximum_naf']),
                feePaid: Money::make($fee['fee_paid']),
            )),
            self::CommercialAsset => collect(config('referral-hubs.default_fees.commercial_asset', []))->map(fn (array $fee) => new FlatFeeData(
                minimumNaf: Money::make($fee['minimum_naf']),
                maximumNaf: Money::makeWhen($fee['maximum_naf']),
                feePaid: Money::make($fee['fee_paid']),
            )),
            self::ConsumerAsset => collect(config('referral-hubs.default_fees.consumer_asset', []))->map(fn (array $fee) => new FlatFeeData(
                minimumNaf: Money::make($fee['minimum_naf']),
                maximumNaf: Money::makeWhen($fee['maximum_naf']),
                feePaid: Money::make($fee['fee_paid']),
            )),
            self::CommercialAssetCopilotProcessing => collect(config('referral-hubs.default_fees.commercial_asset_copilot_processing', []))->map(fn (array $fee) => new FlatFeeData(
                minimumNaf: Money::make($fee['minimum_naf']),
                maximumNaf: Money::makeWhen($fee['maximum_naf']),
                feePaid: Money::make($fee['fee_paid']),
            )),
            default => collect(),
        };
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\ReferralHubs\Data\ReferralFees\PercentageFeeData> $fees
     */
    public function getDefaultPercentageFees(): Collection
    {
        return match ($this) {
            self::CommercialAssetCopilot => collect(config('referral-hubs.default_fees.commercial_asset_copilot', []))->map(fn (array $fee) => new PercentageFeeData(
                amount: $fee['amount'],
                maximum: Money::makeWhen($fee['maximum']),
            )),
            default => collect(),
        };
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Enums\ReferralHubs\ReferralHubAdditionalFeeType>
     */
    public function getDefaultAdditionalFees(): Collection
    {
        /** @var \Illuminate\Support\Collection<int, \App\Enums\ReferralHubs\ReferralHubAdditionalFeeType> */
        return match ($this) {
            ReferralHubLoanType::CommercialAssetCopilotProcessing => collect(ReferralHubAdditionalFeeType::cases()),
            default => collect(),
        };
    }
}
