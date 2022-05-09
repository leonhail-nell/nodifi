<?php

namespace App\Nodifi\Lixi\Resources;

use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Income\Addback;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Income extends FlexibleDataTransferObject
{
    public ?int $sequenceNumber;

    public ?float $grossSalaryAmount;

    public ?string $grossSalaryFrequency;

    public ?string $endDate;

    public ?string $incomeGreaterThanPreviousYear;

    public ?float $profitAfterTax;

    public ?float $profitBeforeTax;

    public ?string $proofCode;

    public ?string $proofSighted;

    public ?string $startDate;

    public ?string $taxOfficeAssessments;

    public ?Addback $addback;
}
