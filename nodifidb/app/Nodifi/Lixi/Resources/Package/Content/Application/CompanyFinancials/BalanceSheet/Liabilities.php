<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Liabilities extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $debtAtNominalValue;

    /** @var float|int|null */
    public $totalCurrentLiabilities;

    /** @var float|int|null */
    public $totalLiabilities;

    /** @var float|int|null */
    public $tradeCreditors;
}
