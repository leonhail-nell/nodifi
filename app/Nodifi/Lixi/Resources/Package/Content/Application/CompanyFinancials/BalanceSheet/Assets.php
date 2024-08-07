<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Assets extends LixiDataTransferObject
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
    public $otherAssets;

    /** @var float|int|null */
    public $rentalProperties;

    /** @var float|int|null */
    public $sharesAndManagedFunds;

    /** @var float|int|null */
    public $tangibleAssets;

    /** @var float|int|null */
    public $totalAssets;

    /** @var float|int|null */
    public $totalCurrentAssets;

    /** @var float|int|null */
    public $totalNetAssets;

    /** @var float|int|null */
    public $tradeDebtors;
}
