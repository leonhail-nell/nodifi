<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\ScoreType;

use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithoutValidation;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class BehaviouralData extends ScoreTypeData
{
    public function __construct(
        #[WithoutValidation]
        public BehaviouralScoreData $behavioural,
    ) {
    }

    public static function fromRequest(ScoreSeekerFormRequest $request): self
    {
        return new self(
            behavioural: BehaviouralScoreData::from($request),
        );
    }
}
