<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class LenderAcceptableAssetsDetails extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $totalLenderAcceptableAssetsAmount;

    /** @var float|int|null */
    public $totalLenderAcceptableAssetsAmountToTotalLiabilityRatio;

    public ?string $description;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\LenderAcceptableAssetsDetails\Asset[]|null */
    public ?array $asset;
}
