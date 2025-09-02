<?php

declare(strict_types=1);

namespace App\Enums\ReferralHubs;

use App\Nodifi\Money\Money;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum ReferralHubAdditionalFeeType: string
{
    case ApplicationTakingFee = 'application_taking_fee';

    case ComplexDealFee = 'complex_deal_fee';

    case PrivateSaleFee = 'private_sale_fee';

    public function toLabel(): string
    {
        return match ($this) {
            self::PrivateSaleFee => 'Private Sale Fee',
            self::ApplicationTakingFee => 'Application Taking Fee',
            self::ComplexDealFee => 'Complex Deal Processing Fee',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::PrivateSaleFee => 'Processing broker will handle collection of private sale documents.',
            self::ComplexDealFee => 'A fee charged for deals with a loan amount above 200k+.',
            default => '',
        };
    }

    public function fee(): Money
    {
        $fees = config('referral-hubs.additional_fees.commercial_asset_copilot_processing');

        return Money::make($fees[$this->value] ?? 0);
    }
}
