<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Lixi\Enum\Condition;
use App\Nodifi\Lixi\Enum\ExcessUsageCalculationMethod;
use App\Nodifi\Lixi\Enum\GoodToBeUsedLocation;
use App\Nodifi\Lixi\Enum\PlantEquipmentAndIndustrialType;
use App\Nodifi\Lixi\Enum\UsageUnitOfMeasurement;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasDescription;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;

class PlantEquipmentAndIndustrial extends LixiDataTransferObject implements AssetDescriptor
{
    use HasDescription;

    public ?string $additionalIDType;

    public ?string $additionalIDValue;

    public ?int $age;

    public ?Condition $condition;

    public ?string $conditionDescription;

    public ?string $description;

    /** @var float|int|null */
    public $effectiveLife;

    public ?int $engineHoursTotal;

    public ?ExcessUsageCalculationMethod $excessUsageCalculationMethod;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\PlantEquipmentAndIndustrial\ExtraFeature[]|null */
    public ?array $extraFeature;

    public ?GoodToBeUsedLocation $goodToBeUsedLocation;

    public ?int $includedUsage;

    public ?string $make;

    public ?string $model;

    public ?string $otherInformation;

    public ?int $quantity;

    public ?string $serialNumber;

    public ?string $servicingHistory;

    public ?PlantEquipmentAndIndustrialType $type;

    public ?int $usageAtStart;

    public ?UsageUnitOfMeasurement $usageUnitOfMeasurement;

    public ?string $year;

    public ?string $x_GoodToBeUsedAddress;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'condition' => Condition::tryFrom(data_get($parameters, 'condition')),
            'excessUsageCalculationMethod' => ExcessUsageCalculationMethod::tryFrom(data_get($parameters, 'excessUsageCalculationMethod')),
            'goodToBeUsedLocation' => GoodToBeUsedLocation::tryFrom(data_get($parameters, 'goodToBeUsedLocation')),
            'type' => PlantEquipmentAndIndustrialType::tryFrom(data_get($parameters, 'type')),
            'usageUnitOfMeasurement' => UsageUnitOfMeasurement::tryFrom(data_get($parameters, 'usageUnitOfMeasurement')),
        ]));
    }

    public function purchaseKind(): Purchase
    {
        return Purchase::industrialPlantLathesEtc();
    }

    public function references(): array
    {
        return [
            'x_GoodToBeUsedAddress',
        ];
    }
}
