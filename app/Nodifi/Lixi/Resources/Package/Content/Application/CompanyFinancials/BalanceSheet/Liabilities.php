<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\CompanyFinancials\BalanceSheet;

use App\Nodifi\Lixi\LixiDataTransferObject;

class Liabilities extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $debtAtNominalValue;

    /** @var float|int|null */
    public $mortgageExistingProperty;

    /** @var float|int|null */
    public $mortgageNewProperty;

    /** @var float|int|null */
    public $otherLiabilities;

    /** @var float|int|null */
    public $otherLoans;

    /** @var float|int|null */
    public $totalCurrentLiabilities;

    /** @var float|int|null */
    public $totalLiabilities;

    /** @var float|int|null */
    public $tradeCreditors;
}
