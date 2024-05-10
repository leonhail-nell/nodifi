<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Actions;

use App\Documents\CreditPaperDocument;
use App\Documents\Documents;
use App\Models\Application\CreditPaper;

readonly class CompleteCreditPaper
{
    public function __construct(
        private Documents $documents,
        private SyncReportData $syncReportData,
    ) {
    }

    public function __invoke(
        CreditPaper $creditPaper,
    ): CreditPaper {
        if ($creditPaper->isPublished()) {
            return $creditPaper;
        }

        $document = new CreditPaperDocument(
            creditPaper: $this->syncReportData->__invoke($creditPaper)
        );

        $creditPaper->completeWithReportUri(
            $this->documents
                ->generatePdf($document)
                ->save(
                    sprintf('credit-paper-pdf/%s/%s.pdf', $creditPaper->application->guid, $document->name())
                )
        );

        return $creditPaper;
    }
}
