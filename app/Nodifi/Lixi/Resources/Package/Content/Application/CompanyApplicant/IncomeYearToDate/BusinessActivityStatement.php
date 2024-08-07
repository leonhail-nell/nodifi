<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyApplicant\IncomeYearToDate;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\LixiDataTransferObject;

class BusinessActivityStatement extends LixiDataTransferObject
{
    use Sequenced;

    public ?int $quarter;

    /** @var float|int|null */
    public $salesAmount;
}
