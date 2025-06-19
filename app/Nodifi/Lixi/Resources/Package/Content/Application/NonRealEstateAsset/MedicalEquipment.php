<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Lixi\Enum\Condition;
use App\Nodifi\Lixi\Enum\ExcessUsageCalculationMethod;
use App\Nodifi\Lixi\Enum\MedicalEquipmentType;
use App\Nodifi\Lixi\Enum\UsageUnitOfMeasurement;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasDescription;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;

class MedicalEquipment extends LixiDataTransferObject implements AssetDescriptor
{
    use HasDescription;

    public ?Condition $condition;

    public ?string $description;

    public ?ExcessUsageCalculationMethod $excessUsageCalculationMethod;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MedicalEquipment\ExtraFeature[]|null */
    public ?array $extraFeature;

    public ?int $includedUsage;

    public ?string $make;

    public ?string $model;

    public ?MedicalEquipmentType $type;

    public ?int $usageAtStart;

    public ?UsageUnitOfMeasurement $usageUnitOfMeasurement;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'condition' => Condition::tryFrom(data_get($parameters, 'condition')),
            'excessUsageCalculationMethod' => ExcessUsageCalculationMethod::tryFrom(data_get($parameters, 'excessUsageCalculationMethod')),
            'type' => MedicalEquipmentType::tryFrom(data_get($parameters, 'type')),
            'usageUnitOfMeasurement' => UsageUnitOfMeasurement::tryFrom(data_get($parameters, 'usageUnitOfMeasurement')),
        ]));
    }

    public function purchaseKind(): Purchase
    {
        return Purchase::medicalEquipment();
    }

    public function toSecurity(): array
    {
        return [
            'kind_id' => $this->purchaseKind()->value,
            'description' => $this->description(),
            'condition' => $this->condition?->toNodifi(),
            'make' => $this->make,
            'model' => $this->model,
        ];
    }
}
