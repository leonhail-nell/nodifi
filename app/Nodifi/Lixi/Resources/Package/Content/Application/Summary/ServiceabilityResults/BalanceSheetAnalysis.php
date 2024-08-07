<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\LixiDataTransferObject;

class BalanceSheetAnalysis extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $daysPayableOutstanding;

    /** @var float|int|null */
    public $daysSalesOutstanding;

    /** @var float|int|null */
    public $debtToEquity;

    /** @var float|int|null */
    public $inventoryTurnover;

    /** @var float|int|null */
    public $netDebt;

    /** @var float|int|null */
    public $netDebtToEBITDA;

    /** @var float|int|null */
    public $workingCapital;

    /** @var float|int|null */
    public $workingCapitalTurnover;
}
