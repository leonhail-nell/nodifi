<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DownsizingHomeDetails extends FlexibleDataTransferObject
{
    /** @var float|int|null */
    public $acceptableAssetTotalValue;

    /** @var float|int|null */
    public $assetsToEquityShortfallRatio;

    /** @var float|int|null */
    public $availableEquity;

    /** @var float|int|null */
    public $downsizeToPropertyValue;

    /** @var float|int|null */
    public $equityShortfallAmount;

    /** @var float|int|null */
    public $propertyToSellTotalValue;

    public ?string $description;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\DownsizingHomeDetails\AcceptableAsset[]|null */
    public ?array $acceptableAsset;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\DownsizingHomeDetails\PropertyToSell[]|null */
    public ?array $propertyToSell;
}
