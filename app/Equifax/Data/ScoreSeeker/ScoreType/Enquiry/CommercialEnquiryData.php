<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\ScoreType\Enquiry;

use App\Equifax\Data\EnquiryAmount;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class CommercialEnquiryData extends EnquiryData
{
    public function __construct(
        public CommercialAccountTypeCode $accountTypeCode,
        public EnquiryAmount $enquiryAmount,
        #[MapInputName('fileNumber')]
        public ?string $enquiryClientReference,
    ) {
    }

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['enquiryAmount'] = [
            'enquiryAmount' => $properties['enquiryAmount'],
        ];

        return $properties;
    }

    public static function fromRequest(ScoreSeekerFormRequest $request): self
    {
        return new self(
            accountTypeCode: CommercialAccountTypeCode::from($request->accountTypeCode),
            enquiryAmount: EnquiryAmount::from($request->only('enquiryAmount')),
            enquiryClientReference: $request->string('fileNumber')->toString() ?: null
        );
    }
}
