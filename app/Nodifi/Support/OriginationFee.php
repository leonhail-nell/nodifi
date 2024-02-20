<?php

namespace App\Nodifi\Support;

use App\Nodifi\Concerns\Makeable;

class OriginationFee
{
    use Makeable;

    public const DEFAULT_LOAN_AMOUNT = 0;

    public const DEFAULT_MINIMUM_ORIGINATION_FEE = 3000;

    public const DEFAULT_PERCENTAGE_OF_LOAN_AMOUNT = 0.10;

    public const DEFAULT_REQUESTED_BROKER_FEE = 0;

    private float $loanAmount;

    private float $requestedBrokerFee;

    private float $minimumOriginationFee;

    private float $percentageOfLoanAmount;

    public function __construct(
        $loanAmount = 0,
        $requestedBrokerFee = 0,
        $minimumOriginationFee = 3000,
        $percentageOfLoanAmount = 0.10,
    ) {
        $this->loanAmount = (float) ($loanAmount ?: static::DEFAULT_LOAN_AMOUNT);
        $this->requestedBrokerFee = (float) ($requestedBrokerFee ?: static::DEFAULT_REQUESTED_BROKER_FEE);
        $this->minimumOriginationFee = (float) ($minimumOriginationFee ?: static::DEFAULT_MINIMUM_ORIGINATION_FEE);
        $this->percentageOfLoanAmount = (float) ($percentageOfLoanAmount ?: static::DEFAULT_PERCENTAGE_OF_LOAN_AMOUNT);
    }

    public function originationFee(): float
    {
        return round(min(
            $this->minimumOriginationFee,
            $this->loanAmount * $this->percentageOfLoanAmount,
            $this->requestedBrokerFee
        ), 2);
    }
}
