<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BrokerContactDetailsGroupData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BrokerContactDetailsUserData;
use App\Data\Data;
use App\Models\Application\CreditPaper;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class BrokerContactDetailsData extends Data
{
    public function __construct(
        public bool $enabled,
        public bool $pageBreak,
        public bool $expanded,
        /** @var \App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperContent\BrokerContactDetailsUserData[] $people */
        public array $people,
        public ?BrokerContactDetailsGroupData $group,
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new self(
            enabled: $creditPaper->report_data->sections?->brokerContactDetails?->enabled ?? true,
            expanded: $creditPaper->report_data->sections?->brokerContactDetails?->expanded ?? true,
            pageBreak: $creditPaper->report_data->sections?->brokerContactDetails?->pageBreak ?? true,
            people: collect($creditPaper->report_data->brokerContactDetails?->users ?? [])
                ->map(BrokerContactDetailsUserData::fromUserId(...))
                ->all(),
            group: filled($creditPaper->report_data->brokerContactDetails?->group)
                ? BrokerContactDetailsGroupData::fromGroupId($creditPaper->report_data->brokerContactDetails->group)
                : null,
        );
    }
}
