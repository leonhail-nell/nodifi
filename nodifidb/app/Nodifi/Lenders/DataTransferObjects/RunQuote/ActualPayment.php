<?php

namespace App\Nodifi\Lenders\DataTransferObjects\RunQuote;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ActualPayment extends FlexibleDataTransferObject
{
    public float $baseRate = 0;

    public float $customerRate;

    public int $termInMonths;

    public float $monthlyPayment;

    public float $commissionIncGst = 0;

    public float $bankFees = 0;

    public float $brokerFee;

    public float $naf;

    public float $balloon = 0;

    public float $accountFee = 0;

    public float $comparisonRate;

    public function __construct(array $parameters)
    {
        parent::__construct(array_merge($parameters, [
            'baseRate' => (float) (data_get($parameters, 'baseRate') ?: 0),
            'commissionIncGst' => (float) (data_get($parameters, 'commissionIncGst') ?: 0),
            'bankFees' => (float) (data_get($parameters, 'bankFees') ?: 0),
            'balloon' => (float) (data_get($parameters, 'balloon') ?: 0),
            'accountFee' => (float) (data_get($parameters, 'accountFee') ?: 0),
        ]));
    }

    public function toArray(): array
    {
        return [
            'base-rate' => $this->baseRate,
            'customer-rate' => $this->customerRate,
            'term-in-months' => $this->termInMonths,
            'monthly-payment' => $this->monthlyPayment,
            'commission-inc-gst' => $this->commissionIncGst,
            'bank-fees' => $this->bankFees,
            'broker-fee' => (float) $this->brokerFee,
            'naf' => (float) $this->naf,
            'balloon' => (float) $this->balloon,
            'account-fee' => $this->accountFee,
            'comparison-rate' => $this->comparisonRate,
        ];
    }
}
