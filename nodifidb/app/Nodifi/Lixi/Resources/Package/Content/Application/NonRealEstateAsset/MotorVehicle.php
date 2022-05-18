<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\AuState;
use App\Nodifi\Lixi\Enum\Condition;
use App\Nodifi\Lixi\Enum\ExcessUsageCalculationMethod;
use App\Nodifi\Lixi\Enum\UsageUnitOfMeasurement;
use App\Nodifi\Lixi\Enum\VehicleSubtype;
use App\Nodifi\Lixi\Enum\VehicleType;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class MotorVehicle extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_GoodToBeUsedAddress;

    /** @var float|int|null */
    public $effectiveLife;

    /** @var float|int|null */
    public $engineCapacity;

    public ?AuState $registeredInState;

    public ?Condition $condition;

    public ?DateTimeImmutable $registrationExpiryDate;

    public ?ExcessUsageCalculationMethod $excessUsageCalculationMethod;

    public ?UsageUnitOfMeasurement $usageUnitOfMeasurement;

    public ?VehicleSubtype $subtype;

    public ?VehicleType $type;

    public ?int $age;

    public ?int $cylinders;

    public ?int $doors;

    public ?int $engineHoursTotal;

    public ?int $includedUsage;

    public ?int $kilometres;

    public ?int $quantity;

    public ?int $usageAtStart;

    public ?string $additionalIDType;

    public ?string $additionalIDValue;

    public ?string $badge;

    public ?string $body;

    public ?string $colour;

    public ?string $conditionDescription;

    public ?string $description;

    public ?string $engineID;

    public ?string $fuelType;

    public ?string $make;

    public ?string $model;

    public ?string $options;

    public ?string $otherInformation;

    public ?string $registrationNumber;

    public ?string $serialNumber;

    public ?string $series;

    public ?string $transmission;

    public ?string $variant;

    public ?string $year;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MotorVehicle\ExtraFeature[]|null */
    public ?array $extraFeature;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'condition' => Condition::tryFrom(data_get($parameters, 'condition')),
            'excessUsageCalculationMethod' => ExcessUsageCalculationMethod::tryFrom(data_get($parameters, 'excessUsageCalculationMethod')),
            'registeredInState' => AuState::tryFrom(data_get($parameters, 'registeredInState')),
            'registrationExpiryDate' => $this->parseDate(data_get($parameters, 'registrationExpiryDate')),
            'subtype' => VehicleSubtype::tryFrom(data_get($parameters, 'subtype')),
            'type' => VehicleType::tryFrom(data_get($parameters, 'type')),
            'usageUnitOfMeasurement' => UsageUnitOfMeasurement::tryFrom(data_get($parameters, 'usageUnitOfMeasurement')),
        ]));
    }
}
