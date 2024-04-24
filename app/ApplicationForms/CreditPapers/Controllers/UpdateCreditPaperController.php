<?php

declare(strict_types=1);

namespace App\ApplicationForms\CreditPapers\Controllers;

use App\ApplicationForms\CreditPapers\Actions\SyncReportData;
use App\ApplicationForms\CreditPapers\Data\Responses\CreditPaperData;
use App\ApplicationForms\CreditPapers\Requests\UpdateCreditPaperRequest;
use App\ApplicationForms\Enums\ApiGroup;
use App\Data\CreditPapers\CreditPaperReportData;
use App\Models\Application\Application;
use App\Models\Application\CreditPaper;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class UpdateCreditPaperController
{
    #[Operation(name: 'Update Credit Paper')]
    #[Tag(ApiGroup::CreditPapers->value)]
    #[Request(UpdateCreditPaperRequest::class)]
    #[Response(CreditPaperData::class)]
    public function __invoke(
        UpdateCreditPaperRequest $request,
        Application $application,
        CreditPaper $creditPaper,
        SyncReportData $syncReportData,
    ) {
        $creditPaper->update([
            'name' => $request->input('name') ?: '',
            'report_data' => CreditPaperReportData::from($request->input('reportData')),
        ]);

        return CreditPaperData::from(
            $syncReportData($creditPaper)
        );
    }
}
