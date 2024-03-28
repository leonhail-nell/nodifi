<?php

declare(strict_types=1);

namespace App\Equifax\Data\EquifaxApply;

use App\Equifax\Data\EnquiryAmount;
use App\Equifax\Data\EnquiryData;
use App\Equifax\Data\EquifaxApply\Mapper\EquifaxApplyCaseMapper;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(EquifaxApplyCaseMapper::class)]
class ConsumerEnquiryData extends EnquiryData
{
    public static function fromRequest(EquifaxApplyFormRequest $request): static
    {
        return new static(
            accountTypeCode: ConsumerAccountTypeCode::from($request->accountTypeCode),
            enquiryAmount: EnquiryAmount::from($request->only('enquiryAmount')),
            enquiryClientReference: $request->optional('fileNumber')
        );
    }
}
