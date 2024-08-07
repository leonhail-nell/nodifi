<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\RealEstateAsset;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\LandAreaUnits;
use App\Nodifi\Lixi\Enum\PoolType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class PropertyFeatures extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $allPropertyFeatures;

    public ?string $builtYear;

    /** @var float|int|null */
    public $floorArea;

    /** @var float|int|null */
    public $landArea;

    public ?LandAreaUnits $landAreaUnits;

    public ?int $numberOfBathrooms;

    public ?int $numberOfBedrooms;

    public ?int $numberOfCarSpaces;

    public ?int $numberOfFloors;

    public ?PoolType $poolType;

    public ?string $propertyDescription;

    public ?string $propertyID;

    public ?string $propertyImage;

    public ?string $roofMaterial;

    public ?int $totalFloorsInDevelopment;

    public ?int $totalUnitsInDevelopment;

    public ?string $wallMaterial;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'landAreaUnits' => LandAreaUnits::tryFrom(data_get($parameters, 'landAreaUnits')),
            'poolType' => PoolType::tryFrom(data_get($parameters, 'poolType')),
        ]));
    }
}
