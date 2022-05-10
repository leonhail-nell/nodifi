<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Employment\SelfEmployed;

use App\Nodifi\Lixi\Resources\ForeignSourcedIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\TrustApplicant\Income\Addback;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BusinessIncome extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public string $startDate;

    public float $profitAfterTax;

    public float $profitBeforeTax;

    public string $proofCode;

    public string $proofSighted;

    public Addback $addback;

    public ForeignSourcedIncome $foreignSourcedIncome;
}
