<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\LixiDataTransferObject;

class ProfitAndLossAnalysis extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $costOfGoodsSoldGrowth;

    /** @var float|int|null */
    public $EBITDAMargin;

    /** @var float|int|null */
    public $EBITDAToInterestCoverage;

    /** @var float|int|null */
    public $grossProfitMargin;

    /** @var float|int|null */
    public $interestCoverage;

    /** @var float|int|null */
    public $netProfitAfterTaxGrowth;

    /** @var float|int|null */
    public $salesGrowth;

    /** @var float|int|null */
    public $taxRate;
}
