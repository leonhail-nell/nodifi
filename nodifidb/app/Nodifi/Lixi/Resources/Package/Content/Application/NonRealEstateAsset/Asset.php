<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\ExcessUsageCalculationMethod;
use App\Nodifi\Lixi\Enum\UsageUnitOfMeasurement;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

abstract class Asset extends FlexibleDataTransferObject
{
    public ?string $x_GoodToBeUsedAddress;

    public ?string $description;

    public ?ExcessUsageCalculationMethod $excessUsageCalculationMethod;

    public ?int $includedUsage;

    public ?string $make;

    public ?string $model;

    public ?string $serialNumber;

    public ?UsageUnitOfMeasurement $usageUnitOfMeasurement;

    public ?int $usageAtStart;

    public ?string $year;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'excessUsageCalculationMethod' => ExcessUsageCalculationMethod::tryFrom(data_get($parameters, 'excessUsageCalculationMethod')),
            'usageUnitOfMeasurement' => UsageUnitOfMeasurement::tryFrom(data_get($parameters, 'usageUnitOfMeasurement')),
        ]));
    }
}
