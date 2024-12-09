<?php

namespace App\Nodifi\Enum\Values;

use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self commercialAsset()
 * @method static self consumerAsset()
 * @method static self businessFunding()
 * @method static self personalLoan()
 * @method static bool isCommercialAsset(int|string $value = null)
 * @method static bool isConsumerAsset(int|string $value = null)
 * @method static bool isBusinessFunding(int|string $value = null)
 * @method static bool isPersonalLoan(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class AppLoanType extends Value
{
    public function toReferralHubLoanType(): ReferralHubLoanType
    {
        return match ($this) {
            self::commercialAsset() => ReferralHubLoanType::CommercialAsset,
            self::consumerAsset() => ReferralHubLoanType::ConsumerAsset,
            self::businessFunding() => ReferralHubLoanType::BusinessFunding,
            self::personalLoan() => ReferralHubLoanType::PersonalLoan,
            default => throw new \InvalidArgumentException("Invalid AppLoanType value: {$this->value}"),
        };
    }
}
