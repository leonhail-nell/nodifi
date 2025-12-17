<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BusinessStructureTreeNodeData;
use App\Data\Data;
use App\Models\Application\CreditPaper;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BusinessStructureTreeData extends Data
{
    public function __construct(
        public bool $enabled,
        public bool $pageBreak,
        public bool $expanded,
        /** @var \App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BusinessStructureTreeNodeData[] $structures */
        public array $structures,
        /** @var \App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BusinessStructureTreeNodeData[] $structures */
        public array $personStructures,
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new self(
            enabled: $creditPaper->report_data->sections?->businessStructureTree->enabled ?? true,
            expanded: $creditPaper->report_data->sections?->businessStructureTree->expanded ?? true,
            pageBreak: $creditPaper->report_data->sections?->businessStructureTree->pageBreak ?? true,
            structures: collect($creditPaper->report_data->businessStructureTree->structures?->toCollection() ?? [])
                ->map(BusinessStructureTreeNodeData::fromCreditPaperData(...))
                ->all(),
            personStructures: ($creditPaper->report_data->peopleStructureTree->structures?->toCollection() ?: collect())
                ->map(BusinessStructureTreeNodeData::fromCreditPaperData(...))
                ->all()
        );
    }
}
