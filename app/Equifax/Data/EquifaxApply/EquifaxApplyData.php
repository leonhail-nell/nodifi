<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Data\Data;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithoutValidation;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class EquifaxApplyData extends Data
{
    public function __construct(
        #[WithoutValidation]
        public BodyData $request,
    ) {
    }

    public static function fromRequest(EquifaxApplyFormRequest $request): static
    {
        if (filled($request->input('fileNumber'))) {
            return new static(
                request: FileBodyData::from($request),
            );
        }

        return new static(
            request: NoFileBodyData::from($request),
        );
    }
}
