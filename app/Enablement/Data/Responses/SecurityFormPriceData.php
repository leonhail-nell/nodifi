<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Purchase;
use App\Nodifi\Money\Money;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class SecurityFormPriceData extends Data
{
    public function __construct(
        public ?Money $purchasePrice,
        public ?Money $cashDeposit,
        public ?Money $tradeInAmount,
        public string $tradeInDescription,
        public ?Money $payoutAmount,
        public string $payoutTo,
        public ?Money $stampDuty,
        public ?Money $gst,
    ) {}

    public static function fromPurchase(Purchase $purchase): static
    {
        return new self(
            purchasePrice: Money::makeWhen($purchase->purchase_price),
            cashDeposit: Money::makeWhen($purchase->cash_deposit),
            tradeInAmount: Money::makeWhen($purchase->trade_in_amount),
            tradeInDescription: $purchase->trade_in_description ?: '',
            payoutAmount: Money::makeWhen($purchase->payout_amount),
            payoutTo: $purchase->payout_to ?: '',
            stampDuty: Money::makeWhen($purchase->stamp_duty),
            gst: Money::makeWhen($purchase->gst_on_property),
        );
    }
}
