<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\ScoreType\Enquiry;

use App\Data\Data;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
abstract class EnquiryData extends Data
{
    abstract public static function fromRequest(ScoreSeekerFormRequest $request);
}
