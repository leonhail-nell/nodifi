<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data\Responses;

use App\Data\Data;
use Carbon\CarbonInterface;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class Period extends Data
{
    public function __construct(
        public readonly int $period,
        public readonly string $formattedDate,
    ) {}

    public static function fromDate(CarbonInterface $date, int $period): self
    {
        return new self(
            period: $period,
            formattedDate: $date->format('d/m/Y'),
        );
    }
}
