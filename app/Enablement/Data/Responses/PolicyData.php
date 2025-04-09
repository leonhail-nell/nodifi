<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Data\KindData;
use App\Enablement\Enums\PolicyProvider;
use App\Models\Application\Purchase;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PolicyData extends Data
{
    public function __construct(
        public string $id,
        public ?KindData $type,
        public string $description,
        public ?string $provider,
        public bool $isFinanced,
        public ?Money $premium,
    ) {}

    public static function fromPurchase(Purchase $purchase): self
    {
        return new self(
            id: $purchase->id,
            type: KindData::tryFrom($purchase->kind),
            description: $purchase->description ?: '',
            provider: PolicyProvider::tryFromNull($purchase->vendor_name)?->value ?: $purchase->vendor_name,
            isFinanced: $purchase->is_financed,
            premium: Money::makeWhen($purchase->purchase_price),
        );
    }
}
