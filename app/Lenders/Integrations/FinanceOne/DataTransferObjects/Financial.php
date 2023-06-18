<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\DataTransferObjects;

use App\Models\Application\Purchase;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\DataTransferObject;

final class Financial extends DataTransferObject
{
    public Money $retailPrice;

    public Money $brokerageFee;

    public Money $existingPayout;

    public Money $deposit;

    public Money $tradeIn;

    /** @var \App\Lenders\Integrations\FinanceOne\DataTransferObjects\Insurances[] */
    public array $insurances;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'retailPrice' => Money::make($parameters['retailPrice']),
            'brokerageFee' => Money::make($parameters['brokerageFee']),
            'existingPayout' => Money::make($parameters['existingPayout']),
            'deposit' => Money::make($parameters['deposit']),
            'tradeIn' => Money::make($parameters['tradeIn']),
        ]));
    }

    public static function fromPurchase(Purchase $purchase): self
    {
        return new self([
            'retailPrice' => $purchase->purchase_price,
            'brokerageFee' => $purchase->application->loan->lender_submission_fields->brokerFee,
            'existingPayout' => $purchase->payout_amount,
            'deposit' => $purchase->cash_deposit,
            'tradeIn' => $purchase->trade_in_amount,
            'insurances' => Insurances::fromModel()->toArray(),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'retailPrice' => $this->retailPrice->toDecimal(),
            'brokerageFee' => $this->brokerageFee->toDecimal(),
            'existingPayout' => $this->existingPayout->toDecimal(),
            'deposit' => $this->existingPayout->toDecimal(),
            'tradeIn' => $this->existingPayout->toDecimal(),
        ]);
    }
}
