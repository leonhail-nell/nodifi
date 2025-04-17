<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Enum\Kinds\Purchase;
use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\Enum\AircraftType;
use App\Nodifi\Lixi\Enum\Condition;
use App\Nodifi\Lixi\Enum\ExcessUsageCalculationMethod;
use App\Nodifi\Lixi\Enum\UsageUnitOfMeasurement;
use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Resources\Concerns\HasDescription;
use App\Nodifi\Lixi\Resources\Contracts\AssetDescriptor;
use Carbon\CarbonInterface;

class Aircraft extends LixiDataTransferObject implements AssetDescriptor
{
    use HasDescription;
    use ParsesDates;

    public ?string $additionalIDType;

    public ?string $additionalIDValue;

    public ?int $age;

    public ?int $airFrameHours;

    public ?Condition $condition;

    public ?string $conditionDescription;

    public ?string $description;

    /** @var float|int|null */
    public $effectiveLife;

    public ?int $engineHoursTotal;

    public ?int $engineHoursTTR;

    public ?string $engineID;

    public ?ExcessUsageCalculationMethod $excessUsageCalculationMethod;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Aircraft\ExtraFeature[]|null */
    public ?array $extraFeature;

    public ?int $includedUsage;

    public ?string $make;

    public ?string $model;

    public ?string $otherInformation;

    public ?int $quantity;

    public ?CarbonInterface $registrationExpiryDate;

    public ?string $registrationNumber;

    public ?string $serialNumber;

    public ?string $servicingHistory;

    public ?AircraftType $type;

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
            'registrationExpiryDate' => $this->parseDate(data_get($parameters, 'registrationExpiryDate')),
            'type' => AircraftType::tryFrom(data_get($parameters, 'type')),
            'usageUnitOfMeasurement' => UsageUnitOfMeasurement::tryFrom(data_get($parameters, 'usageUnitOfMeasurement')),
        ]));
    }

    public function purchaseKind(): Purchase
    {
        return Purchase::otherNotListed();
    }

    public function references(): array
    {
        return [
            'x_GoodToBeUsedAddress',
        ];
    }
}
