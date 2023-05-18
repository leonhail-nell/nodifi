<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateQuoteApplication;

use App\Http\Helpers\DataHelpers;
use App\Nodifi\Money\Money;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class Result extends FlexibleDataTransferObject
{
    public Money $amount;

    public Money $applicationFee;

    public Money $brokerFee;

    public float $comparisonRate;

    public Money $fundedAmount;

    public string $id;

    public float $rate;

    public Money $repaymentFortnightly;

    public Money $repaymentMonthly;

    public Money $repaymentWeekly;

    public int $term;

    public string $url;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'amount' => Money::make($parameters['amount'] ?? null),
            'applicationFee' => Money::make($parameters['applicationFee'] ?? null),
            'brokerFee' => Money::make($parameters['brokerFee'] ?? null),
            'comparisonRate' => (float) ($parameters['comparisonRate'] ?? null),
            'fundedAmount' => Money::make($parameters['fundedAmount'] ?? null),
            'rate' => (float) ($parameters['rate'] ?? null),
            'repaymentFortnightly' => Money::make($parameters['repaymentFortnightly'] ?? null),
            'repaymentMonthly' => Money::make($parameters['repaymentMonthly'] ?? null),
            'repaymentWeekly' => Money::make($parameters['repaymentWeekly'] ?? null),
        ]));
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(
            array_merge(
                array_of_strings(parent::toArray(), only: [
                    'id',
                    'url',
                ]),
                [
                    'amount' => $this->amount->toFloat(),
                    'applicationFee' => $this->applicationFee->toFloat(),
                    'brokerFee' => $this->brokerFee->toFloat(),
                    'fundedAmount' => $this->fundedAmount->toFloat(),
                    'repaymentFortnightly' => $this->repaymentFortnightly->toFloat(),
                    'repaymentMonthly' => $this->repaymentMonthly->toFloat(),
                    'repaymentWeekly' => $this->repaymentWeekly->toFloat(),
                ]
            ), 'snake');
    }
}
