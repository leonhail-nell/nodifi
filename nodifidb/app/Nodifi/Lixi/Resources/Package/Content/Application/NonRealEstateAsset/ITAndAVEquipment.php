<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset;

class ITAndAVEquipment extends Equipment
{
    public ?string $excessUsageCalculationMethod;

    public ?int $includedUsage;

    public ?string $make;

    public ?string $model;

    public ?int $usageAtStart;

    public ?string $usageUnitOfMeasurement;

    public ?string $year;

    /** @var \App\Nodifi\Lixi\Resources\Package\Content\Application\NonRealEstateAsset\ITAndAVEquipment\ExtraFeature[]|null */
    public ?array $extraFeature;
}
