<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport;

use App\Data\CreditPapers;
use App\Data\Data;
use App\Models\Application\Calculator;
use DateTimeImmutable;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CalculatorData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public string $description,
        public DateTimeImmutable $createdAt,
        public bool $enabled,
    ) {
    }

    public static function fromCalculatorAndCreditPaperData(
        Calculator $calculator,
        CreditPapers\CalculatorData $calculatorData,
    ): self {
        return new static(
            id: $calculator->id,
            name: $calculator->type->value,
            description: $calculator->input?->description ?? '',
            createdAt: $calculator->created_at,
            enabled: $calculatorData->enabled
        );
    }
}
