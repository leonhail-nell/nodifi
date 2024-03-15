<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class CurrentNameData extends Data
{
    public function __construct(
        public string $familyName,
        public string $firstGivenName,
        public ?string $otherGivenName,
    ) {
    }
}
