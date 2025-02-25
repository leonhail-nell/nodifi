<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Actions\SyncReportData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\ApplicationForms\CreditPapers\Requests\UpdateCreditPaperRequest;
use App\Data\CreditPapers\CreditPaperReportData;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;

class UpdateCreditPaperController
{
    public function __invoke(
        UpdateCreditPaperRequest $request,
        Application $application,
        CreditPaper $creditPaper,
        SyncReportData $syncReportData,
    ) {
        $creditPaper->update([
            'name' => $request->input('name') ?: '',
            'report_data' => CreditPaperReportData::fromUpdateCreditPaperRequest($request),
        ]);

        return CreditPaperData::fromCreditPaper(
            $syncReportData($creditPaper)
        );
    }
}
