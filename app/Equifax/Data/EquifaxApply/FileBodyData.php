<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Attributes\WithoutValidation;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class FileBodyData extends BodyData
{
    public function __construct(
        #[WithoutValidation]
        public EnquiryHeaderData $enquiryHeader,
        #[WithoutValidation]
        public BureauReferenceData $enquiryData,
    ) {
    }

    public static function fromRequest(EquifaxApplyFormRequest $request): static
    {
        return new static(
            enquiryHeader: EnquiryHeaderData::from($request),
            enquiryData: BureauReferenceData::from($request),
        );
    }
}
