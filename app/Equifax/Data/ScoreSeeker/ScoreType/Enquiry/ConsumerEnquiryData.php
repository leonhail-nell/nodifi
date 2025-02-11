<?php

declare(strict_types=1);

namespace App\Equifax\Data\ScoreSeeker\ScoreType\Enquiry;

use App\Equifax\Data\EnquiryAmount;
use App\Equifax\Data\ScoreSeeker\Mapper\ScoreSeekerCaseMapper;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Optional;

#[MapOutputName(ScoreSeekerCaseMapper::class)]
class ConsumerEnquiryData extends EnquiryData
{
    public function __construct(
        public ConsumerAccountTypeCode $accountTypeCode,
        public EnquiryAmount $enquiryAmount,
        public Optional|string $enquiryClientReference,
    ) {}

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['enquiryAmount'] = [
            'enquiryAmount' => $properties->get('enquiryAmount'),
        ];

        return $properties;
    }

    public static function fromRequest(ScoreSeekerFormRequest $request): self
    {
        return new self(
            accountTypeCode: ConsumerAccountTypeCode::from($request->accountTypeCode),
            enquiryAmount: EnquiryAmount::from($request->only('enquiryAmount')),
            enquiryClientReference: $request->optional('fileNumber')
        );
    }
}
