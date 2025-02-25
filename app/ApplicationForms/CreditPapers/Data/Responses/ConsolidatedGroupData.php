<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\Data\Data;
use App\Models\Application\CreditPaper;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ConsolidatedGroupData extends Data
{
    public function __construct(
        public bool $enabled,
        public bool $pageBreak,
        public bool $expanded,
        public bool $financialScorecard,
        public bool $profitability,
        public bool $cashFlow,
        public bool $fundingAndDebtServicing,
        public bool $businessValue,
        public bool $industryAnalysis,
        public bool $observations,
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new self(
            enabled: $creditPaper->report_data->sections?->consolidatedGroup?->enabled ?? true,
            expanded: $creditPaper->report_data->sections?->consolidatedGroup?->expanded ?? true,
            pageBreak: $creditPaper->report_data->sections?->consolidatedGroup?->pageBreak ?? true,
            financialScorecard: $creditPaper->report_data->consolidatedGroup?->financialScorecard ?? true,
            profitability: $creditPaper->report_data->consolidatedGroup?->profitability ?? true,
            cashFlow: $creditPaper->report_data->consolidatedGroup?->cashFlow ?? true,
            fundingAndDebtServicing: $creditPaper->report_data->consolidatedGroup?->fundingAndDebtServicing ?? true,
            businessValue: $creditPaper->report_data->consolidatedGroup?->businessValue ?? true,
            industryAnalysis: $creditPaper->report_data->consolidatedGroup?->industryAnalysis ?? true,
            observations: $creditPaper->report_data->consolidatedGroup?->observations ?? true,
        );
    }
}
