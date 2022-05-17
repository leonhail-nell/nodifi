<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class WaterRights extends FlexibleDataTransferObject
{
    public ?int $accessRights;

    public ?int $numberOfShares;

    public ?string $administrativePlanNumber;

    public ?string $descriptionOfWaterRights;

    public ?string $lotNumber;

    public ?string $nameOfCorporation;

    public ?string $waterLicenceNumber;

    public ?string $waterShareCertificateOfTitleNumber;
}
