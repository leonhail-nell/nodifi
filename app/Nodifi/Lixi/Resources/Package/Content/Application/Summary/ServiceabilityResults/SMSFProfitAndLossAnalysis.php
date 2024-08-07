<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\LixiDataTransferObject;

class SMSFProfitAndLossAnalysis extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $cashFlow;

    /** @var float|int|null */
    public $incomeAvailableForServicing;

    /** @var float|int|null */
    public $investmentIncomeAfterShading;

    /** @var float|int|null */
    public $investmentShadingPercentage;

    /** @var float|int|null */
    public $loanRepayments;

    /** @var float|int|null */
    public $rentalIncomeAfterShading;

    /** @var float|int|null */
    public $rentalIncomeShadingPercentage;

    /** @var float|int|null */
    public $totalIncomeAfterShading;

    /** @var float|int|null */
    public $totalIncomeShadingAmount;
}
