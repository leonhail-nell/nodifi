<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Optional;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class CurrentNameData extends Data
{
    public function __construct(
        public string $familyName,
        public string $firstGivenName,
        public Optional|string|null $otherGivenName,
    ) {
    }

    public static function fromScoreSeekerRequest(ScoreSeekerFormRequest $request): static
    {
        return new static(
            familyName: $request->string('familyName')->toString(),
            firstGivenName: $request->string('firstGivenName')->toString(),
            otherGivenName: $request->optional('otherGivenName', fn ($value) => trim($value)) ?: Optional::create(),
        );
    }
}
