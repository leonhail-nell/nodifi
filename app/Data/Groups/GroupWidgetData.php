<?php

declare(strict_types=1);

namespace App\Data\Groups;

use Spatie\LaravelData\Data;

class GroupWidgetData extends Data
{
    public function __construct(
        public ?int $originationFee,
        public ?float $customerDiscountRate,
    ) {
    }

    public static function fromArray(array $parameters): GroupWidgetData
    {
        return new self(
            $parameters['originationFee'] ?? null,
            $parameters['customerDiscountRate'] ?? null,
        );
    }
}
