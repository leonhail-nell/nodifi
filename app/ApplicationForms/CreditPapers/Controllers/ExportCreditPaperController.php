<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\Documents\CreditPaperDocument;
use App\Documents\Documents;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;

class ExportCreditPaperController
{
    public function __invoke(
        Application $application,
        CreditPaper $creditPaper,
        Documents $documents,
    ) {
        return $documents
            ->generatePdf(new CreditPaperDocument($creditPaper))->download();
    }
}
