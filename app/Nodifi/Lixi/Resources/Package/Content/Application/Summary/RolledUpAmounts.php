<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\Summary;

use App\Nodifi\Lixi\LixiDataTransferObject;

class RolledUpAmounts extends LixiDataTransferObject
{
    /** @var float|int|null */
    public $applicationMaximumBorrowingAmountPercentageWithLMI;

    /** @var float|int|null */
    public $applicationMaximumBorrowingAmountPercentageWithoutLMI;

    /** @var float|int|null */
    public $netAssetAmount;

    /** @var float|int|null */
    public $totalAmount;

    /** @var float|int|null */
    public $totalAssetAmount;

    /** @var float|int|null */
    public $totalAvailableEquityWithLMI;

    /** @var float|int|null */
    public $totalAvailableEquityWithoutLMI;

    /** @var float|int|null */
    public $totalCreditLimitAmount;

    /** @var float|int|null */
    public $totalInstitutionLiabilityAmount;

    /** @var float|int|null */
    public $totalLiabilityAmount;

    /** @var float|int|null */
    public $totalNewFunds;

    /** @var float|int|null */
    public $totalNonRealEstateAssetAmount;

    /** @var float|int|null */
    public $totalOFILiabilityAmount;

    /** @var float|int|null */
    public $totalRealEstateAssetAmount;

    /** @var float|int|null */
    public $totalSecurityAmount;
}
