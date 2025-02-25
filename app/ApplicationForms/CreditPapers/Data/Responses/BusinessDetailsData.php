<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BusinessDetailsBusinessData;
use App\Data\Data;
use App\Models\Application\CreditPaper;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessDetailsData extends Data
{
    public function __construct(
        public bool $enabled,
        public bool $pageBreak,
        public bool $expanded,
        /** @var \App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BusinessDetailsBusinessData[] $business */
        public array $businesses,
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new self(
            enabled: $creditPaper->report_data->sections?->businessDetails?->enabled ?? true,
            expanded: $creditPaper->report_data->sections?->businessDetails?->expanded ?? true,
            pageBreak: $creditPaper->report_data->sections?->businessDetails?->pageBreak ?? true,
            businesses: collect($creditPaper->report_data->businessDetails->toCollection())
                ->map(BusinessDetailsBusinessData::fromCreditPaperData(...))
                ->all(),
        );
    }
}
