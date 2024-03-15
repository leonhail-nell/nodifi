<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\ScoreType;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithoutValidation;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class WhatIfScoreData extends Data
{
    public function __construct(
        #[WithoutValidation]
        public ScorecardIdData $requestedScores,
        #[WithoutValidation]
        public EnquiryData $enquiry,
    ) {
    }

    public static function fromArray(ScoreSeekerFormRequest $request): self
    {
        return new self(
            requestedScores: ScorecardIdData::from($request),
            enquiry: EnquiryData::from($request)
        );
    }
}
