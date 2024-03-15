<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithoutValidation;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class ScoreSeekerData extends Data
{
    public function __construct(
        #[WithoutValidation]
        public BodyData $request,
    ) {
    }

    public static function fromRequest(ScoreSeekerFormRequest $request): self
    {
        return new self(
            request: BodyData::fromRequest($request),
        );
    }
}
