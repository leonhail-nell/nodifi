<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class DownsizingHomeDetails extends FlexibleDataTransferObject
{
    public ?float $acceptableAssetTotalValue;

    public ?float $assetsToEquityShortfallRatio;

    public ?float $availableEquity;

    public ?float $downsizeToPropertyValue;

    public ?float $equityShortfallAmount;

    public ?float $propertyToSellTotalValue;

    public ?string $description;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\DownsizingHomeDetails\AcceptableAsset[]|null */
    public ?array $acceptableAsset;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\RetirementDetails\Applicant\RepaymentOptions\DownsizingHomeDetails\PropertyToSell[]|null */
    public ?array $propertyToSell;
}
