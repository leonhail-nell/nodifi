<?php

declare(strict_types=1);

namespace App\Equifax\Data\Enquiry;

use App\Data\Data;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
abstract class EnquiryData extends Data
{
    abstract public static function fromRequest(EquifaxApplyFormRequest $request);
}
