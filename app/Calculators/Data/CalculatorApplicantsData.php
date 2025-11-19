<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\Calculators\Enums\CalculatorType;
use App\Data\Data;
use App\Nodifi\Support\PartTree\PartTree;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CalculatorApplicantsData extends Data
{
    public function __construct(
        public string $applicationId,
        public CalculatorType $type,
        /** @var \App\Calculators\Data\PartyData[] $availableApplicants */
        public array $availableApplicants,
    ) {}

    public static function fromApplicationCalculator(PartTree $tree, CalculatorType $calculatorType): static
    {
        $applicants = $tree
            ->applicants($calculatorType->applicantTypes())
            ->values();

        return new static(
            applicationId: $tree->application->id,
            type: $calculatorType,
            availableApplicants: $applicants
                ->map(PartyData::fromBusinessOrPerson(...))
                ->sortBy([
                    ['kind.id', 'asc'],
                    ['name', 'asc'],
                ])
                ->values()
                ->all(),
        );
    }
}
