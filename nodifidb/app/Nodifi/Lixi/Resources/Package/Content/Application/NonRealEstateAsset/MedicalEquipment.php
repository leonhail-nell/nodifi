<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\Condition;
use App\Nodifi\Lixi\Enum\ExcessUsageCalculationMethod;
use App\Nodifi\Lixi\Enum\MedicalEquipmentType;
use App\Nodifi\Lixi\Enum\UsageUnitOfMeasurement;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class MedicalEquipment extends FlexibleDataTransferObject
{
    public ?Condition $condition;

    public ?ExcessUsageCalculationMethod $excessUsageCalculationMethod;

    public ?MedicalEquipmentType $type;

    public ?UsageUnitOfMeasurement $usageUnitOfMeasurement;

    public ?int $includedUsage;

    public ?int $usageAtStart;

    public ?string $description;

    public ?string $make;

    public ?string $model;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MedicalEquipment\ExtraFeature[]|null */
    public ?array $extraFeature;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'condition' => Condition::tryFrom(data_get($parameters, 'condition')),
            'excessUsageCalculationMethod' => ExcessUsageCalculationMethod::tryFrom(data_get($parameters, 'excessUsageCalculationMethod')),
            'type' => MedicalEquipmentType::tryFrom(data_get($parameters, 'type')),
            'usageUnitOfMeasurement' => UsageUnitOfMeasurement::tryFrom(data_get($parameters, 'usageUnitOfMeasurement')),
        ]));
    }
}
