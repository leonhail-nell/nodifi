<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\Data\Data;
use App\Models\Application\CreditPaper;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ProposedScenarioData extends Data
{
    public function __construct(
        public bool $enabled,
        public bool $pageBreak,
        public bool $expanded,
        public ?string $scenario,
        public bool $entitySummary,
        public bool $sourceAndFunds,
        public bool $debtServicingRatios,
        public bool $commentary,
        public bool $facilitiesDetailsBreakdown,
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new self(
            enabled: $creditPaper->report_data->sections?->proposedScenario?->enabled ?? true,
            expanded: $creditPaper->report_data->sections?->proposedScenario?->expanded ?? true,
            pageBreak: $creditPaper->report_data->sections?->proposedScenario?->pageBreak ?? true,
            scenario: $creditPaper->report_data->proposedScenario->id,
            entitySummary: $creditPaper->report_data->proposedScenario->entitySummary,
            sourceAndFunds: $creditPaper->report_data->proposedScenario->sourceAndFunds,
            debtServicingRatios: $creditPaper->report_data->proposedScenario->servicing,
            commentary: $creditPaper->report_data->proposedScenario->commentary,
            facilitiesDetailsBreakdown: $creditPaper->report_data->proposedScenario->facilitiesDetailsBreakdown,
        );
    }
}
