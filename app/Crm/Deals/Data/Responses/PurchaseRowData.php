<?php

declare(strict_types=1);

namespace App\Crm\Deals\Data\Responses;

use App\Data\Data;
use App\Models\Application\Purchase;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class PurchaseRowData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly ?string $description,
        /** @var array<string, string> $purchaseMetadata */
        public readonly array $purchaseMetadata,
        public readonly Money $purchasePrice,
        public readonly Money $depositTrade,
        public readonly Money $amountRequired,
    ) {}

    public static function fromPurchase(Purchase $purchase): self
    {
        return new self(
            id: $purchase->id,
            description: $purchase->formatted_description,
            purchaseMetadata: $purchase->metadata->toArray(),
            purchasePrice: Money::make($purchase->purchase_price),
            depositTrade: Money::make($purchase->cash_deposit)->add(Money::make($purchase->trade_in_amount)),
            amountRequired: Money::make($purchase->required_loan_amount),
        );
    }
}
