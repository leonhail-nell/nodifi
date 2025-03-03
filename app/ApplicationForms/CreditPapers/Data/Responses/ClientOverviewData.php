<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\Data\Data;
use App\Models\Application\CreditPaper;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ClientOverviewData extends Data
{
    public function __construct(
        public bool $enabled,
        public bool $pageBreak,
        public bool $expanded,
        public bool $showPrimaryBorrowerDetails,
        public bool $showBusinessBackground,
        public ?bool $showBusinessStrategy,
        public bool $showManagementExperience,
        public string $businessBackground,
        public string $businessStrategy,
        public string $managementExperience,
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new self(
            enabled: $creditPaper->report_data->sections?->clientOverview?->enabled ?? true,
            expanded: $creditPaper->report_data->sections?->clientOverview?->expanded ?? true,
            pageBreak: $creditPaper->report_data->sections?->clientOverview?->pageBreak ?? true,
            showPrimaryBorrowerDetails: $creditPaper->report_data->clientOverview?->showPrimaryBorrowerDetails ?? true,
            showBusinessBackground: $creditPaper->report_data->businessBackground->enabled,
            showBusinessStrategy: $creditPaper->report_data->businessStrategy?->enabled,
            showManagementExperience: $creditPaper->report_data->managementExperience->enabled,
            businessBackground: $creditPaper->report_data->businessBackground->text ?? '',
            businessStrategy: $creditPaper->report_data->businessStrategy?->text ?? '',
            managementExperience: $creditPaper->report_data->managementExperience->text ?? '',
        );
    }
}
