<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\SMSFProfitAndLoss;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Expenses extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $fundExpenses;

    /** @var float|int|null */
    public $otherExpenses;

    /** @var float|int|null */
    public $pensionPayments;

    /** @var float|int|null */
    public $taxes;

    /** @var float|int|null */
    public $totalExpenses;
}
