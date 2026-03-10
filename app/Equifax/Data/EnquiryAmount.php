<?php

declare(strict_types=1);

namespace App\Equifax\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Spatie\LaravelData\Attributes\Hidden;

class EnquiryAmount extends Data
{
    public function __construct(
        #[Hidden]
        public Money $enquiryAmount,
    ) {}

    public static function prepareForPipeline(array $properties): array
    {
        $properties['enquiryAmount'] = Money::make($properties['enquiryAmount'] ?? 0);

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
