<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\LixiDataTransferObject;

class WaterRights extends LixiDataTransferObject
{
    public ?int $accessRights;

    public ?string $administrativePlanNumber;

    public ?string $descriptionOfWaterRights;

    public ?string $lotNumber;

    public ?string $nameOfCorporation;

    public ?int $numberOfShares;

    public ?string $waterLicenceNumber;

    public ?string $waterShareCertificateOfTitleNumber;
}
