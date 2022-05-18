<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\Condition;
use App\Nodifi\Lixi\Enum\ExcessUsageCalculationMethod;
use App\Nodifi\Lixi\Enum\GoodToBeUsedLocation;
use App\Nodifi\Lixi\Enum\PlantEquipmentAndIndustrialType;
use App\Nodifi\Lixi\Enum\UsageUnitOfMeasurement;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PlantEquipmentAndIndustrial extends FlexibleDataTransferObject
{
    public ?string $x_GoodToBeUsedAddress;

    /** @var float|int|null */
    public $effectiveLife;

    public ?Condition $condition;

    public ?ExcessUsageCalculationMethod $excessUsageCalculationMethod;

    public ?GoodToBeUsedLocation $goodToBeUsedLocation;

    public ?PlantEquipmentAndIndustrialType $type;

    public ?UsageUnitOfMeasurement $usageUnitOfMeasurement;

    public ?int $age;

    public ?int $engineHoursTotal;

    public ?int $includedUsage;

    public ?int $quantity;

    public ?int $usageAtStart;

    public ?string $additionalIDType;

    public ?string $additionalIDValue;

    public ?string $conditionDescription;

    public ?string $description;

    public ?string $make;

    public ?string $model;

    public ?string $otherInformation;

    public ?string $serialNumber;

    public ?string $servicingHistory;

    public ?string $year;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PlantEquipmentAndIndustrial\ExtraFeature[]|null */
    public ?array $extraFeature;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'condition' => Condition::tryFrom(data_get($parameters, 'condition')),
            'excessUsageCalculationMethod' => ExcessUsageCalculationMethod::tryFrom(data_get($parameters, 'excessUsageCalculationMethod')),
            'goodToBeUsedLocation' => GoodToBeUsedLocation::tryFrom(data_get($parameters, 'goodToBeUsedLocation')),
            'type' => PlantEquipmentAndIndustrialType::tryFrom(data_get($parameters, 'type')),
            'usageUnitOfMeasurement' => UsageUnitOfMeasurement::tryFrom(data_get($parameters, 'usageUnitOfMeasurement')),
        ]));
    }
}
