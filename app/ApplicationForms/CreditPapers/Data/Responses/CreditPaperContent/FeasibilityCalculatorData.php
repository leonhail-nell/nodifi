<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent;

use App\Data\CreditPapers\FeasibilityData;
use App\Data\Data;
use App\Models\Application\Calculator;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FeasibilityCalculatorData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $description,
        public DateTimeImmutable $createdAt,
        public bool $enabled,
    ) {}

    public static function fromCalculator(
        Calculator $calculator,
        ?FeasibilityData $feasibilityData,
    ): self {
        return new self(
            id: $calculator->id,
            name: $calculator->type->value,
            description: $calculator->input?->description ?? '',
            createdAt: $calculator->created_at,
            enabled: $feasibilityData
                ?->calculators
                ->first(fn ($data) => $data->id === $calculator->id)
                ?->enabled ?? false
        );
    }
}
