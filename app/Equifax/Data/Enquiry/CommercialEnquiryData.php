<?php

declare(strict_types=1);

namespace App\Equifax\Data\Enquiry;

use App\Equifax\Data\EnquiryAmount;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class CommercialEnquiryData extends EnquiryData
{
    public function __construct(
        public CommercialAccountTypeCode $accountTypeCode,
        public EnquiryAmount $enquiryAmount,
    ) {}

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['enquiryAmount'] = [
            'enquiryAmount' => $properties->get('enquiryAmount'),
        ];

        return $properties;
    }

    public static function fromRequest(EquifaxApplyFormRequest $request): self
    {
        return new self(
            accountTypeCode: CommercialAccountTypeCode::from($request->accountTypeCode),
            enquiryAmount: EnquiryAmount::from($request->only('enquiryAmount')),
        );
    }
}
