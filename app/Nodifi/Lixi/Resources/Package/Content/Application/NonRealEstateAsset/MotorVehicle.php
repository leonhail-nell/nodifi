<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\AuState;
use App\Nodifi\Lixi\Enum\Condition;
use App\Nodifi\Lixi\Enum\ExcessUsageCalculationMethod;
use App\Nodifi\Lixi\Enum\UsageUnitOfMeasurement;
use App\Nodifi\Lixi\Enum\VehicleSubtype;
use App\Nodifi\Lixi\Enum\VehicleType;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasDescription;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;

class MotorVehicle extends LixiDataTransferObject implements AssetDescriptor
{
    use HasDescription {
        toSecurity as baseToSecurity;
    }
    use ParsesDates;

    private const string ADDITIONAL_ID_TYPE_NVIC = 'NVIC';

    public ?string $additionalIDType;

    public ?string $additionalIDValue;

    public ?int $age;

    public ?string $badge;

    public ?string $body;

    public ?string $colour;

    public ?Condition $condition;

    public ?string $conditionDescription;

    public ?int $cylinders;

    public ?string $description;

    public ?int $doors;

    /** @var float|int|null */
    public $effectiveLife;

    /** @var float|int|null */
    public $engineCapacity;

    public ?int $engineHoursTotal;

    public ?string $engineID;

    public ?ExcessUsageCalculationMethod $excessUsageCalculationMethod;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\MotorVehicle\ExtraFeature[]|null */
    public ?array $extraFeature;

    public ?string $fuelType;

    public ?int $includedUsage;

    public ?int $kilometres;

    public ?string $make;

    public ?string $model;

    public ?string $options;

    public ?string $otherInformation;

    public ?int $quantity;

    public ?AuState $registeredInState;

    public ?CarbonInterface $registrationExpiryDate;

    public ?string $registrationNumber;

    public ?string $serialNumber;

    public ?string $series;

    public ?VehicleSubtype $subtype;

    public ?string $transmission;

    public ?VehicleType $type;

    public ?int $usageAtStart;

    public ?UsageUnitOfMeasurement $usageUnitOfMeasurement;

    public ?string $variant;

    public ?string $year;

    public ?string $x_GoodToBeUsedAddress;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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

    public function hasNvic(): bool
    {
        return $this->additionalIDType === self::ADDITIONAL_ID_TYPE_NVIC
            && filled($this->additionalIDValue);
    }

    public function isMotorcycle(): bool
    {
        if (! $this->type) {
            return false;
        }

        if ($this->type->equals(VehicleType::motorcycle())) {
            return true;
        }

        return $this->type->equals(VehicleType::car())
            && Str::endsWith($this->description, '(Bike)');
    }

    public function purchaseKind(): Purchase
    {
        return match (true) {
            $this->type?->isTrailer() => Purchase::lightTrailer(),
            $this->type?->isTruck() && in_array($this->subtype, [
                VehicleSubtype::beaverTailTruck(),
                VehicleSubtype::cabChassisTruck(),
                VehicleSubtype::tipperTruck(),
                VehicleSubtype::traybackTruck(),
                VehicleSubtype::vacuumTruck(),
                VehicleSubtype::waterTruck(),
            ]) => Purchase::rigidTruck45t(),
            $this->subtype?->isPrimeMover() => Purchase::primeMover(),
            default => Purchase::motorVehicle()
        };
    }

    public function references(): array
    {
        return [
            'x_GoodToBeUsedAddress',
        ];
    }

    public function toNodifi(): array
    {
        return [
            'make' => $this->make,
            'model' => trim("{$this->model} {$this->variant}"),
            'year_of_manufacture' => $this->year,
            'nvic' => $this->hasNvic() ? $this->additionalIDValue : null,
        ];
    }

    public function toSecurity(): array
    {
        return array_merge($this->baseToSecurity(), [
            'nvic' => $this->hasNvic() ? $this->additionalIDValue : null,
            'variant' => $this->variant,
        ]);
    }
}
