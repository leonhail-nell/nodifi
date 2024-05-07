<?php

declare(strict_types=1);

namespace App\Calculators\Data;

use App\Calculators\Enums\CalculatorType;
use App\Data\Data;
use App\Nodifi\Support\PartTree\PartTree;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CalculatorApplicantsData extends Data
{
    public function __construct(
        public string $applicationId,
        public CalculatorType $type,
        #[DataCollectionOf(PartyData::class)]
        public DataCollection $availableApplicants,
    ) {
    }

    public static function fromApplicationCalculator(PartTree $tree, CalculatorType $calculatorType): static
    {
        $applicants = $tree->applicants($calculatorType->applicantTypes());

        return new static(
            applicationId: $tree->application->id,
            type: $calculatorType,
            availableApplicants: PartyData::collection($applicants->values()),
        );
    }
}
