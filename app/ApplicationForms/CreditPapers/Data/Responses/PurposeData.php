<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\Data\Data;
use App\Models\Application\CreditPaper;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class PurposeData extends Data
{
    public function __construct(
        public bool $enabled,
        public bool $pageBreak,
        public bool $expanded,
        public string $content,
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new self(
            enabled: $creditPaper->report_data->sections?->purpose?->enabled ?? true,
            expanded: $creditPaper->report_data->sections?->purpose?->expanded ?? true,
            pageBreak: $creditPaper->report_data->sections?->purpose?->pageBreak ?? true,
            content: $creditPaper->report_data->introduction->text,
        );
    }
}
