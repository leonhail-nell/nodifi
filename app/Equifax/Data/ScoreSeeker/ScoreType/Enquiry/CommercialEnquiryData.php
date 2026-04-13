<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\ScoreType\Enquiry;

use App\Equifax\Data\EnquiryAmount;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Enums\CommercialAccountTypeCode;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Optional;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class CommercialEnquiryData extends EnquiryData
{
    public function __construct(
        public CommercialAccountTypeCode $accountTypeCode,
        public EnquiryAmount $enquiryAmount,
        public Optional|string $enquiryClientReference,
    ) {}

    public static function prepareForPipeline(array $properties): array
    {
        $properties['enquiryAmount'] = [
            'enquiryAmount' => $properties['enquiryAmount'],
        ];

        return $properties;
    }

    public static function fromRequest(ScoreSeekerFormRequest $request): self
    {
        return new self(
            accountTypeCode: CommercialAccountTypeCode::from($request->input('accountTypeCode')),
            enquiryAmount: EnquiryAmount::from($request->only('enquiryAmount')),
            enquiryClientReference: $request->optional('fileNumber')
        );
    }
}
