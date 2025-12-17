<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent;

use App\Data\CreditPapers;
use App\Data\Data;
use App\Models\Application\Calculator;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FeasibilityPersonData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        /** @var \App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\FeasibilityCalculatorData[] $tools */
        public array $tools,
        public bool $pageBreak = false,
    ) {}

    public static function fromPerson(
        Person $person,
        ?CreditPapers\FeasibilityData $feasibilityData,
    ): self {
        return new self(
            id: $person->id,
            name: $person->display_name,
            tools: $person->calculators
                ->reject->isFinancialScorecard()
                ->map(fn (Calculator $calculator) => FeasibilityCalculatorData::fromCalculator(
                    $calculator,
                    $feasibilityData
                ))
                ->values()
                ->all(),
            pageBreak: $feasibilityData->pageBreak ?? false,
        );
    }
}
