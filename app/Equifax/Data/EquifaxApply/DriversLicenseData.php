<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Equifax\Data\DriversLicenseData as BaseDriversLicenseData;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class DriversLicenseData extends BaseDriversLicenseData
{
}
