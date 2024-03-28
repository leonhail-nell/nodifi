<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Equifax\Data\EmployerData as BaseEmployerData;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use App\Equifax\Enums\EmploymentType;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class EmployerData extends BaseEmployerData
{
    public static function fromRequest(EquifaxApplyFormRequest $request): static
    {
        return new static(
            name: $request->input('employerName'),
            type: EmploymentType::Current
        );
    }
}
