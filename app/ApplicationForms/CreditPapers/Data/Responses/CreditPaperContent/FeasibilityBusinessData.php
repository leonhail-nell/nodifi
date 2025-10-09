<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent;

use App\Data\CreditPapers;
use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class FeasibilityBusinessData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        /** @var \App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\FeasibilityCalculatorData[] $tools */
        public array $tools,
        public bool $pageBreak = false,
    ) {}

    public static function fromBusiness(
        Business $business,
        ?CreditPapers\FeasibilityData $feasibilityData,
    ): self {
        return new self(
            id: $business->id,
            name: $business->display_name,
            tools: $business->calculators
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
