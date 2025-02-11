<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Equifax\Data\EmploymentData as BaseEmploymentData;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class EmploymentData extends BaseEmploymentData
{
    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['employer'] = EmployerData::fromString($properties->get('employerName'));

        return $properties;
    }
}
