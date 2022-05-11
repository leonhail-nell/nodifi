<?php

namespace App\Nodifi\Lixi\Resources\Package;

use App\Nodifi\Lixi\Resources\Duration;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Term extends FlexibleDataTransferObject
{
    public ?int $totalTermDuration;

    public ?string $totalTermType;

    public ?string $totalTermUnits;

    public ?float $GSTOnTermCharges;

    public ?string $GSTOnTermChargesCapitalised;

    public ?float $termChargesAmount;

    public ?int $duration;

    public ?string $units;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Term\DistinctLoanPeriod[]|null */
    public ?array $distinctLoanPeriod;

    public ?string $loanReviewDate;

    public ?Duration $loanReviewPeriod;
}
