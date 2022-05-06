<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\EstimatedValue;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ContractDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MotorVehicle;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\OtherAsset;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NonRealEstateAsset extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $transaction;

    public ?string $type;

    public ?EstimatedValue $estimatedValue;

    public ?ContractDetails $contractDetails;

    public ?MotorVehicle $motorVehicle;

    public ?FinancialAsset $financialAsset;

    public ?OtherAsset $otherAsset;
}
