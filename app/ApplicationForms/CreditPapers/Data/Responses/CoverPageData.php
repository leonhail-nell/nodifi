<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\Data\Data;
use App\Models\Application\CreditPaper;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CoverPageData extends Data
{
    public function __construct(
        public bool $enabled,
        public bool $expanded,
        public string $title,
        public string $subtitle,
        public string $documentColour,
    ) {}

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new self(
            enabled: $creditPaper->report_data->sections?->coverPage->enabled ?? true,
            expanded: $creditPaper->report_data->sections?->coverPage->expanded ?? true,
            title: $creditPaper->report_data->coverPage->title ?? '',
            subtitle: $creditPaper->report_data->coverPage->subtitle ?? '',
            documentColour: blank($creditPaper->report_data->coverPage->colour)
                ? $creditPaper->application->group->settings->theme->primaryColour ?? ''
                : $creditPaper->report_data->coverPage->colour ?? '',
        );
    }
}
