<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Enum\ExcessUsageCalculationMethod;
use App\Nodifi\Lixi\Enum\UsageUnitOfMeasurement;

class Watercraft extends LixiDataTransferObject
{
    public ?ExcessUsageCalculationMethod $excessUsageCalculationMethod;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Watercraft\ExtraFeature[]|null */
    public ?array $extraFeature;

    public ?string $hullIdentificationNumber;

    public ?int $includedUsage;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\Watercraft\OutboardMotor[]|null */
    public ?array $outboardMotor;

    public ?int $usageAtStart;

    public ?UsageUnitOfMeasurement $usageUnitOfMeasurement;

    public ?string $watercraftOfficialNumber;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'excessUsageCalculationMethod' => ExcessUsageCalculationMethod::tryFrom(data_get($parameters, 'excessUsageCalculationMethod')),
            'usageUnitOfMeasurement' => UsageUnitOfMeasurement::tryFrom(data_get($parameters, 'usageUnitOfMeasurement')),
        ]));
    }
}
