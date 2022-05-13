<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\Applicant;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalGrossIncome;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults\TotalNetIncome;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class ServiceabilityResults extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?float $DSR;

    public ?float $DTI;

    public ?float $NSR;

    public ?Applicant $applicant;

    public ?TotalGrossIncome $totalGrossIncome;

    public ?TotalNetIncome $totalNetIncome;
}
