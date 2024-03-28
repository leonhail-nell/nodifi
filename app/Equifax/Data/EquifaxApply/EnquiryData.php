<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Data\Data;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithoutValidation;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class EnquiryData extends Data
{
    public function __construct(
        #[WithoutValidation]
        public IndividualData $individual,
        #[WithoutValidation]
        public ConsumerEnquiryData $enquiry,
    ) {
    }

    public static function fromRequest(EquifaxApplyFormRequest $request): static
    {
        return new static(
            individual: IndividualData::from($request),
            enquiry: ConsumerEnquiryData::from($request),
        );
    }
}
