<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\EstimatedValue;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\PercentOwned;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ContractDetails;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\FinancialAsset;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ITAndAVEquipment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MotorVehicle;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\OfficeEquipment;
use App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\OtherAsset;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class NonRealEstateAsset extends FlexibleDataTransferObject
{
    public int $sequenceNumber;

    public ?string $uniqueID;

    public ?string $x_VendorTaxInvoice;

    public ?string $x_CustomerTransactionAnalysis;

    public ?string $assetReferenceNumber;

    public ?string $transaction;

    public ?string $type;

    public ?ContractDetails $contractDetails;

    public ?EstimatedValue $estimatedValue;

    public ?ITAndAVEquipment $ITAndAVEquipment;

    public ?OfficeEquipment $officeEquipment;

    public ?MotorVehicle $motorVehicle;

    public ?FinancialAsset $financialAsset;

    public ?OtherAsset $otherAsset;

    public ?PercentOwned $percentOwned;
}
