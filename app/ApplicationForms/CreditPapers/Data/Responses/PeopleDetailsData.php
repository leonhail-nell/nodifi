<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\PeopleDetailsUserData;
use App\Data\Data;
use App\Models\Application\CreditPaper;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PeopleDetailsData extends Data
{
    public function __construct(
        public bool $enabled,
        public bool $pageBreak,
        public bool $expanded,
        /** @var \App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\PeopleDetailsUserData[] $people */
        public array $people,
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new self(
            enabled: $creditPaper->report_data->sections?->peopleDetails?->enabled ?? true,
            expanded: $creditPaper->report_data->sections?->peopleDetails?->expanded ?? true,
            pageBreak: $creditPaper->report_data->sections?->peopleDetails?->pageBreak ?? true,
            people: collect($creditPaper->report_data->personDetails->toCollection())
                ->map(PeopleDetailsUserData::fromCreditPaperData(...))
                ->all(),
        );
    }
}
