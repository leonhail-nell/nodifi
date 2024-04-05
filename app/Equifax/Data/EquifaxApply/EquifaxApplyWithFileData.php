<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Data\Data;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithoutValidation;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class EquifaxApplyWithFileData extends Data
{
    public function __construct(
        #[WithoutValidation]
        public BodyData $request,
    ) {
    }

    public static function fromRequest(EquifaxApplyFormRequest $request): static
    {
        return new static(
            request: BodyData::from($request),
        );
    }
}
