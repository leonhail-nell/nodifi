<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application;

use App\Nodifi\Enum\Polar;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\Holding;
use App\Nodifi\Lixi\Enum\Occupancy;
use App\Nodifi\Lixi\Enum\PrimaryPurposeRealEstateAsset;
use App\Nodifi\Lixi\Enum\PrimaryUsage;
use App\Nodifi\Lixi\Enum\RealEstateAssetStatus;
use App\Nodifi\Lixi\Enum\Remoteness;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Commercial;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\EstimatedValue;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\PropertyType;
use App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Residential;
use App\Nodifi\Lixi\Resources\PercentOwned;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class RealEstateAsset extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $x_Address;

    public ?Polar $construction;

    public ?Holding $holding;

    public ?Polar $innerCity;

    public ?Occupancy $occupancy;

    public ?int $populationSize;

    public ?PrimaryPurposeRealEstateAsset $primaryPurpose;

    public ?PrimaryUsage $primaryUsage;

    public ?string $propertyID;

    public ?Remoteness $remoteness;

    public ?RealEstateAssetStatus $status;

    public ?Commercial $commercial;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Encumbrance[]|null */
    public ?array $encumbrance;

    public ?EstimatedValue $estimatedValue;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Insurance[]|null */
    public ?array $insurance;

    public ?PercentOwned $percentOwned;

    /** @var \App\Nodifi\Lixi\Reosurces\Package\Content\Application\RealEstateAsset\PropertyExpense[]|null */
    public ?array $properyExpense;

    /** @var \App\Nodifi\Lixi\Reosurces\Package\Content\Application\RealEstateAsset\PropertyFeatures[]|null */
    public ?array $propertyFeatures;

    public ?PropertyType $propertyType;

    public ?Residential $residential;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset\Title[]|null */
    public ?array $title;

    // ---------------------------------------------------
    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'construction' => Polar::tryFrom(data_get($parameters, 'construction')),
            'holding' => Holding::tryFrom(data_get($parameters, 'holding')),
            'innerCity' => Polar::tryFrom(data_get($parameters, 'innerCity')),
            'occupancy' => Occupancy::tryFrom(data_get($parameters, 'occupancy')),
            'primaryPurpose' => PrimaryPurposeRealEstateAsset::tryFrom(data_get($parameters, 'primaryPurpose')),
            'primaryUsage' => PrimaryUsage::tryFrom(data_get($parameters, 'primaryUsage')),
            'remoteness' => Remoteness::tryFrom(data_get($parameters, 'remoteness')),
            'status' => RealEstateAssetStatus::tryFrom(data_get($parameters, 'status')),
        ]));
    }
}
