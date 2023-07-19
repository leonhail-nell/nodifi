<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Response;

use App\Concerns\CastsFromSaloon;
use App\Lenders\Integrations\Macquarie\Enum\LvrBand;
use App\Lenders\Integrations\Macquarie\Enum\PaymentFrequency;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class Quote extends FlexibleDataTransferObject
{
    use CastsFromSaloon;

    public Money $gross_payment;

    public PaymentFrequency $payment_frequency;

    public Money $customer_rate;

    public Money $financier_rate;

    public LvrBand $lvr_band;

    public Money $brokerage_amount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'gross_payment' => Money::make($parameters['gross_payment'] ?? null),
            'payment_frequency' => PaymentFrequency::tryFrom($parameters['payment_frequency'] ?? null),
            'customer_rate' => Money::make($parameters['customer_rate'] ?? null),
            'financier_rate' => Money::make($parameters['financier_rate'] ?? null),
            'lvr_band' => LvrBand::tryFrom($parameters['lvr_band'] ?? null),
            'brokerage_amount' => Money::make($parameters['brokerage_amount'] ?? null),
        ]));
    }

    public function toArray(): array
    {
        return [
            'gross_payment' => $this->gross_payment->toDecimal(),
            'payment_frequency' => (string) $this->payment_frequency,
            'customer_rate' => $this->customer_rate->toDecimal(),
            'financier_rate' => $this->financier_rate->toDecimal(),
            'lvr_band' => (string) $this->lvr_band,
            'brokerage_amount' => $this->brokerage_amount->toDecimal(),
        ];
    }
}
