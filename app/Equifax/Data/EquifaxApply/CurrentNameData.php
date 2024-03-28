<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Equifax\Data\CurrentNameData as BaseCurrentNameData;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class CurrentNameData extends BaseCurrentNameData
{
}
