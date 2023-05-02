<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Pepper\DataTransferObjects\Consumer\Assets;

use App\Lenders\Integrations\Pepper\DataTransferObjects\DataTransferObject;
use App\Models\Application\Purchase;
use App\Nodifi\Money\Money;

final class TradeIn extends DataTransferObject
{
    public Money $paymentAmount;

    public Money $value;

    public function __construct(array $parameters = [])
    {
        parent::__construct([
            'paymentAmount' => Money::make($parameters['paymentAmount'] ?? null),
            'value' => Money::make($parameters['value'] ?? null),
        ]);
    }

    public static function fromModel(Purchase $purchase): self
    {
        return new self([
            'paymentAmount' => $purchase->payout_amount,
            'value' => $purchase->trade_in_amount,
        ]);
    }

    public function toArray(): array
    {
        return [
            'paymentAmount' => $this->paymentAmount->toFloat(),
            'value' => $this->value->toFloat(),
        ];
    }
}
