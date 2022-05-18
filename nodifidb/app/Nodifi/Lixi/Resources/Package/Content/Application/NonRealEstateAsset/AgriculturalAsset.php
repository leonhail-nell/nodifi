<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\AgriculturalAssetType;
use App\Nodifi\Lixi\Enum\AuState;
use App\Nodifi\Lixi\Enum\Condition;
use App\Nodifi\Lixi\Enum\ExcessUsageCalculationMethod;
use App\Nodifi\Lixi\Enum\GoodToBeUsedLocation;
use App\Nodifi\Lixi\Enum\LandAreaUnits;
use App\Nodifi\Lixi\Enum\UsageUnitOfMeasurement;
use DateTimeImmutable;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AgriculturalAsset extends FlexibleDataTransferObject
{
    use ParsesDates;

    public ?string $x_GoodToBeUsedAddress;

    /** @var float|int|null */
    public $cropArea;

    /** @var float|int|null */
    public $effectiveLife;

    public ?AgriculturalAssetType $type;

    public ?AuState $registeredInState;

    public ?Condition $condition;

    public ?DateTimeImmutable $registrationExpiryDate;

    public ?ExcessUsageCalculationMethod $excessUsageCalculationMethod;

    public ?GoodToBeUsedLocation $goodToBeUsedLocation;

    public ?LandAreaUnits $cropAreaUnits;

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

    public ?string $engineID;

    public ?string $expectedHarvestYear;

    public ?string $make;

    public ?string $model;

    public ?string $otherInformation;

    public ?string $registrationNumber;

    public ?string $serialNumber;

    public ?string $servicingHistory;

    public ?string $year;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\AgriculturalAsset\ExtraFeature[]|null */
    public ?array $extraFeature;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'condition' => Condition::tryFrom(data_get($parameters, 'condition')),
            'cropAreaUnits' => LandAreaUnits::tryFrom(data_get($parameters, 'cropAreaUnits')),
            'excessUsageCalculationMethod' => ExcessUsageCalculationMethod::tryFrom(data_get($parameters, 'excessUsageCalculationMethod')),
            'goodToBeUsedLocation' => GoodToBeUsedLocation::tryFrom(data_get($parameters, 'goodToBeUsedLocation')),
            'registeredInState' => AuState::tryFrom(data_get($parameters, 'registeredInState')),
            'registrationExpiryDate' => $this->parseDate(data_get($parameters, 'registrationExpiryDate')),
            'type' => AgriculturalAssetType::tryFrom(data_get($parameters, 'type')),
            'usageUnitOfMeasurement' => UsageUnitOfMeasurement::tryFrom(data_get($parameters, 'usageUnitOfMeasurement')),
        ]));
    }
}
