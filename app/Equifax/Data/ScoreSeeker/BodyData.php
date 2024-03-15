<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Data\ScoreSeeker\ScoreType\BehaviouralData;
use App\Equifax\Data\ScoreSeeker\ScoreType\ScoreTypeData;
use App\Equifax\Data\ScoreSeeker\ScoreType\WhatIfData;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithoutValidation;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class BodyData extends Data
{
    public function __construct(
        #[WithoutValidation]
        public EnquiryHeaderData $enquiryHeader,
        #[WithoutValidation]
        public ScoreTypeData $scoreType,
        #[WithoutValidation]
        public SubjectIdentityData $subjectIdentity,
    ) {
    }

    public static function fromRequest(ScoreSeekerFormRequest $request): self
    {
        return new self(
            enquiryHeader: EnquiryHeaderData::from($request),
            scoreType: match ($request->enum('reportType', ScoreSeekerReportType::class)) {
                ScoreSeekerReportType::WhatIf => WhatIfData::from($request),
                ScoreSeekerReportType::Behavioural => BehaviouralData::from($request),
            },
            subjectIdentity: SubjectIdentityData::from($request),
        );
    }
}
