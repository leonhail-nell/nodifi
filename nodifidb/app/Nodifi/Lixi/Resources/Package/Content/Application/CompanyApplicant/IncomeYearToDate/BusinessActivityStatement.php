<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeYearToDate;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class BusinessActivityStatement extends LixiDataTransferObject
{
    use Sequenced;

    public ?int $quarter;

    /** @var float|int|null */
    public $salesAmount;
}
