<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Actions;

use App\Documents\CreditPaperDocument;
use App\Documents\Documents;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;

readonly class CompleteCreditPaper
{
    public function __construct(
        private Documents $documents,
        private SyncReportData $syncReportData,
    ) {
    }

    public function __invoke(
        Application $application,
        CreditPaper $creditPaper,
    ): CreditPaper {
        if ($creditPaper->isPublished()) {
            return $creditPaper;
        }

        $document = new CreditPaperDocument(
            application: $application,
            creditPaper: $this->syncReportData->__invoke($creditPaper)
        );

        $creditPaper->completeWithReportUri(
            $this->documents
                ->generatePdf($document)
                ->save(
                    sprintf('application-pdf/%s/%s.pdf', $application->guid, $document->name())
                )
        );

        return $creditPaper;
    }
}
