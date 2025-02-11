<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\Hidden;

class EnquiryAmount extends Data
{
    public function __construct(
        #[Hidden]
        public Money $enquiryAmount,
    ) {}

    public static function prepareForPipeline(Collection $properties): Collection
    {
        $properties['enquiryAmount'] = Money::make($properties->get('enquiryAmount') ?? 0);

        return $properties;
    }

    public function with(): array
    {
        return [
            '_attributes' => [
                'currency-code' => 'AUD',
            ],
            '_value' => (string) $this->enquiryAmount->toInteger(),
        ];
    }
}
