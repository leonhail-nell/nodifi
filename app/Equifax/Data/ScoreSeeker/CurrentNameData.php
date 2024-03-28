<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker;

use App\Equifax\Data\CurrentNameData as BaseCurrentNameData;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class CurrentNameData extends BaseCurrentNameData
{
}
