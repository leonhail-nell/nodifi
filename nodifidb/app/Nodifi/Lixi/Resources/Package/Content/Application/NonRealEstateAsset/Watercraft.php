<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\Enum\ExcessUsageCalculationMethod;
use App\Nodifi\Lixi\Enum\UsageUnitOfMeasurement;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Watercraft extends FlexibleDataTransferObject
{
    public ?ExcessUsageCalculationMethod $excessUsageCalculationMethod;

    public ?UsageUnitOfMeasurement $usageUnitOfMeasurement;

    public ?int $includedUsage;

    public ?int $usageAtStart;

    public ?string $hullIdentificationNumber;

    public ?string $watercraftOfficialNumber;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Watercraft\ExtraFeature[]|null */
    public ?array $extraFeature;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Watercraft\OutboardMotor[]|null */
    public ?array $outboardMotor;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'excessUsageCalculationMethod' => ExcessUsageCalculationMethod::tryFrom(data_get($parameters, 'excessUsageCalculationMethod')),
            'usageUnitOfMeasurement' => UsageUnitOfMeasurement::tryFrom(data_get($parameters, 'usageUnitOfMeasurement')),
        ]));
    }
}
