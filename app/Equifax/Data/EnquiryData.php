<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use App\Equifax\Enums\ConsumerAccountTypeCode;
use Illuminate\Support\Collection;

class EnquiryData extends Data
{
    public function __construct(
        public ConsumerAccountTypeCode $accountTypeCode,
        public EnquiryAmount $enquiryAmount,
    ) {
    }

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['enquiryAmount'] = [
            'enquiryAmount' => $properties['enquiryAmount'],
        ];

        return $properties;
    }
}
