<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Lixi\Resources\EstimatedValue;
use App\Nodifi\Lixi\Resources\Package\Content\Application\Liability\PercentOwned;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Residential;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RealEstateAsset extends FlexibleDataTransferObject
{
    public ?int $sequenceNumber;

    public ?string $uniqueID;

    public ?string $x_Address;

    public ?string $occupancy;

    public ?string $primaryPurpose;

    public ?string $primaryUsage;

    public string $transaction;

    public EstimatedValue $estimatedValue;

    /** @var \App\Nodifi\Lixi\Resources\RentalIncome[]|null */
    public $rentalIncome;

    public ?PercentOwned $percentOwned;

    public ?Residential $residential;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Encumbrance[]|null */
    public ?array $encumbrance;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title[]|null */
    public ?array $title;

    public ?array $propertyFeatures;
}
