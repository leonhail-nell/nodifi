<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\ScoreType;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Enums\ScoreCardId;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class ScorecardIdData extends Data
{
    public function __construct(
        /** @var \App\Equifax\Enums\ScoreCardId[] */
        public array $scorecardId,
    ) {
    }

    public static function fromRequest(ScoreSeekerFormRequest $request): self
    {
        return new self(
            scorecardId: ScoreCardId::fromScoreSeekerRequest($request),
        );
    }
}
