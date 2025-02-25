<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\ReportSummary\Data\ReportSummaryData;
use App\Equifax\Requests\EquifaxDownloadReportsCsvRequest;
use App\Nodifi\Enum\RoleName;
use Illuminate\Support\Facades\Gate;

class SummaryEquifaxReportsController
{
    public function __invoke(EquifaxDownloadReportsCsvRequest $request): ReportSummaryData
    {
        Gate::allowIf(
            $request->user()?->hasRole(RoleName::GroupAppManager) ?: false,
            'You do not have permission to access this Equifax Summary data.',
        );

        return ReportSummaryData::fromRequest($request);
    }
}
