<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\AgriculturalAssetType;
use App\Nodifi\Lixi\Enum\AuState;
use App\Nodifi\Lixi\Enum\Condition;
use App\Nodifi\Lixi\Enum\ExcessUsageCalculationMethod;
use App\Nodifi\Lixi\Enum\GoodToBeUsedLocation;
use App\Nodifi\Lixi\Enum\LandAreaUnits;
use App\Nodifi\Lixi\Enum\UsageUnitOfMeasurement;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasDescription;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;
use Carbon\CarbonInterface;

class AgriculturalAsset extends LixiDataTransferObject implements AssetDescriptor
{
    use HasDescription;
    use ParsesDates;

    public ?string $additionalIDType;

    public ?string $additionalIDValue;

    public ?int $age;

    public ?Condition $condition;

    public ?string $conditionDescription;

    /** @var float|int|null */
    public $cropArea;

    public ?LandAreaUnits $cropAreaUnits;

    public ?string $description;

    /** @var float|int|null */
    public $effectiveLife;

    public ?int $engineHoursTotal;

    public ?string $engineID;

    public ?ExcessUsageCalculationMethod $excessUsageCalculationMethod;

    public ?string $expectedHarvestYear;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\AgriculturalAsset\ExtraFeature[]|null */
    public ?array $extraFeature;

    public ?GoodToBeUsedLocation $goodToBeUsedLocation;

    public ?int $includedUsage;

    public ?string $make;

    public ?string $model;

    public ?string $otherInformation;

    public ?int $quantity;

    public ?AuState $registeredInState;

    public ?CarbonInterface $registrationExpiryDate;

    public ?string $registrationNumber;

    public ?string $serialNumber;

    public ?string $servicingHistory;

    public ?AgriculturalAssetType $type;

    public ?int $usageAtStart;

    public ?UsageUnitOfMeasurement $usageUnitOfMeasurement;

    public ?string $year;

    public ?string $x_GoodToBeUsedAddress;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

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

    public function purchaseKind(): Purchase
    {
        return Purchase::agriculturalMachinery();
    }

    public function references(): array
    {
        return [
            'x_GoodToBeUsedAddress',
        ];
    }
}
