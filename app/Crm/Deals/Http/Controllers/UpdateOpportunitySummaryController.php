<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\OpportunitySummaryData;
use App\Crm\Deals\Http\Requests\UpdateOpportunitySummaryRequest;
use App\Models\Application\Application;

final readonly class UpdateOpportunitySummaryController
{
    public function __invoke(
        UpdateOpportunitySummaryRequest $request,
        Application $application,
    ) {
        $application->update([
            'approval_conditions' => $request->input('approvalConditions'),
            'settlement_conditions' => $request->input('settlementConditions'),
            'approval_date' => $request->localDate('approvalDate'),
        ]);

        return OpportunitySummaryData::fromApplication($application);
    }
}
