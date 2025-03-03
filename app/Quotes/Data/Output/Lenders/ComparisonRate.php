<?php

declare(strict_types=1);

namespace App\Quotes\Data\Output\Lenders;

use App\Data\Data;
use App\Data\Mappers\KebabCaseMapper;
use Spatie\LaravelData\Attributes\MapOutputName;

#[MapOutputName(KebabCaseMapper::class)]
final class ComparisonRate extends Data
{
    public function __construct(
        public float $comparisonRate,
    ) {}

    public static function fromArray(array $input): static
    {
        return new self(
            comparisonRate: (float) ($input['Customer Rate'] ?? 0),
        );
    }
}
