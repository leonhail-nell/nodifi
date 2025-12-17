<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BusinessDetailsBusinessData;
use App\Data\CreditPapers\BusinessData;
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
        /** @var \App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BusinessDetailsBusinessData[] $business */
        public array $people,
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new self(
            enabled: $creditPaper->report_data->sections?->businessDetails->enabled ?? true,
            expanded: $creditPaper->report_data->sections?->businessDetails->expanded ?? true,
            pageBreak: $creditPaper->report_data->sections?->businessDetails->pageBreak ?? true,
            businesses: $creditPaper->report_data->businessDetails->toCollection()
                ->map(BusinessDetailsBusinessData::fromCreditPaperData(...))
                ->all(),
            people: collect($creditPaper->report_data->spvDetails)
                ->map(BusinessData::fromArray(...))
                ->map(BusinessDetailsBusinessData::fromSPVCreditPaperData(...))
                ->all(),
        );
    }
}
