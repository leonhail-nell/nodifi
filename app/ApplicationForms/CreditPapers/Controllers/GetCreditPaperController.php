<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Actions\SyncReportData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;

class GetCreditPaperController
{
    public function __invoke(
        Application $application,
        CreditPaper $creditPaper,
        SyncReportData $syncReportData,
    ) {
        return CreditPaperData::fromCreditPaper($syncReportData($creditPaper));
    }
}
