<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeYearToDate;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class BusinessActivityStatement extends FlexibleDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $salesAmount;

    public ?int $quarter;
}
