<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

use App\Nodifi\Lixi\LixiDataTransferObject;

class LenderAcceptableAssetsDetails extends LixiDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\LenderAcceptableAssetsDetails\Asset[]|null */
    public ?array $asset;

    public ?string $description;

    /** @var float|int|null */
    public $totalLenderAcceptableAssetsAmount;

    /** @var float|int|null */
    public $totalLenderAcceptableAssetsAmountToTotalLiabilityRatio;
}
