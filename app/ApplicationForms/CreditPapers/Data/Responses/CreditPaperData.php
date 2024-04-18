<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Data\Responses;

use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperReport\CreditPaperReportData;
use App\Data\Data;
use App\Models\Application\CreditPaper;
use DateTimeImmutable;

class CreditPaperData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
        public bool $isDraft,
        public string $reportUri,
        public CreditPaperReportData $reportData,
        public ?DateTimeImmutable $generatedAt,
        public DateTimeImmutable $createdAt,
        public DateTimeImmutable $updatedAt,
    ) {
    }

    public static function fromCreditPaper(CreditPaper $creditPaper): self
    {
        return new static(
            id: $creditPaper->id,
            name: $creditPaper->name,
            isDraft: $creditPaper->isDraft(),
            reportUri: $creditPaper->report_uri ?: '',
            reportData: CreditPaperReportData::from($creditPaper),
            generatedAt: $creditPaper->generated_at,
            createdAt: $creditPaper->created_at,
            updatedAt: $creditPaper->updated_at
        );
    }
}
