<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term;

use App\Nodifi\Lixi\Resources\Duration;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DistinctLoanPeriod extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $startDate;

    public string $endDate;

    public string $interestType;

    public string $paymentType;

    public float $totalFeesAmount;

    public float $totalInterestAmount;

    public int $totalRepayments;

    public float $totalRepaymentsAmount;

    public Duration $duration;

    /** @var \App\Nodifi\Lixi\Resources\Repayment[] */
    public array $repayment;
}
