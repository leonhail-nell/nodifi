<?php

declare(strict_types=1);

namespace App\MyCRM\Data\Brokers;

use App\MyCRM\Data;

final class LenderListData extends Data
{
    public function __construct(
        public string $name,
        public float $percentage,
    ) {}

    public static function fromArray(array $parameters): static
    {
        return new self(
            name: $parameters['lenderName'] ?? '',
            percentage: (float) ($parameters['percentage'] ?? 0),
        );
    }
}
