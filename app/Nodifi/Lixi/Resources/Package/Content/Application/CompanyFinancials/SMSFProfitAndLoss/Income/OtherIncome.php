<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\SMSFProfitAndLoss\Income;

use App\Nodifi\Lixi\LixiDataTransferObject;

class OtherIncome extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $investmentIncome;

    /** @var float|int|null */
    public $rentalIncome;

    /** @var float|int|null */
    public $totalOtherIncome;
}
