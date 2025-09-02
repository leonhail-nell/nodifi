<?php

declare(strict_types=1);

namespace App\ReferralHubs\Data\Responses\ReferralFees;

use App\Data\Data;
use App\Enums\ReferralHubs\ReferralHubAdditionalFeeType;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class AdditionalFeeData extends Data
{
    public function __construct(
        public string $id,
        public ReferralHubAdditionalFeeType $type,
        public Money $amount,
        public string $formattedName,
        public string $description,
    ) {}

    public static function fromAdditionalFeeType(ReferralHubAdditionalFeeType $feeType): self
    {
        return new self(
            id: $feeType->value,
            type: $feeType,
            amount: $feeType->fee(),
            formattedName: $feeType->toLabel(),
            description: $feeType->description(),
        );
    }
}
