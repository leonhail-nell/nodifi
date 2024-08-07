<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary\ServiceabilityResults;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\LixiDataTransferObject;

class CashFlow extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    /** @var float|int|null */
    public $availableIncomeDebtServicing;

    /** @var float|int|null */
    public $capitalisationRate;

    /** @var float|int|null */
    public $grossRentalAmount;

    /** @var float|int|null */
    public $growthCapitalExpenditure;

    /** @var float|int|null */
    public $incomeIncentives;

    /** @var float|int|null */
    public $maintenanceCapitalExpenditure;

    /** @var float|int|null */
    public $netPropertyIncome;

    /** @var float|int|null */
    public $netPropertyIncomePostInterest;

    /** @var float|int|null */
    public $netRentalAmount;

    /** @var float|int|null */
    public $nonRecoverableOutgoings;

    /** @var float|int|null */
    public $nonRecoverableOutgoingsGrowth;

    /** @var float|int|null */
    public $recoverableOutgoings;

    /** @var float|int|null */
    public $recoverableOutgoingsGrowth;

    /** @var float|int|null */
    public $totalGrossPropertyIncome;

    /** @var float|int|null */
    public $totalOutgoings;
}
