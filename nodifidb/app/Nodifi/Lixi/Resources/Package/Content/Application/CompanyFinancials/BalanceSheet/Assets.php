<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Assets extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $cash;

    /** @var float|int|null */
    public $cashAndCashEquivalents;

    /** @var float|int|null */
    public $intangibles;

    /** @var float|int|null */
    public $inventory;

    /** @var float|int|null */
    public $tangibleAssets;

    /** @var float|int|null */
    public $totalAssets;

    /** @var float|int|null */
    public $totalCurrentAssets;

    /** @var float|int|null */
    public $tradeDebtors;
}
