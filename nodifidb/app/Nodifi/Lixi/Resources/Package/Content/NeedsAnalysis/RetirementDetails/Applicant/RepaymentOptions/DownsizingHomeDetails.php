<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DownsizingHomeDetails extends FlexibleDataTransferObject
{
    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\DownsizingHomeDetails\AcceptableAsset[]|null */
    public ?array $acceptableAsset;

    /** @var float|int|null */
    public $acceptableAssetTotalValue;

    /** @var float|int|null */
    public $assetsToEquityShortfallRatio;

    /** @var float|int|null */
    public $availableEquity;

    public ?string $description;

    /** @var float|int|null */
    public $downsizeToPropertyValue;

    /** @var float|int|null */
    public $equityShortfallAmount;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\DownsizingHomeDetails\PropertyToSell[]|null */
    public ?array $propertyToSell;

    /** @var float|int|null */
    public $propertyToSellTotalValue;
}
