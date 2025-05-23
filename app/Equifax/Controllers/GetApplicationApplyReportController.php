<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Data\Responses\ApplyEquifaxReportData;
use App\Equifax\Enums\ReportType;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use Illuminate\Http\Request;
use RuntimeException;

final readonly class GetApplicationApplyReportController
{
    public function __invoke(
        Request $request,
        Application $application,
        EquifaxReport $equifaxReport,
    ) {
        $request->authenticatedUser()
            ->can('view', [
                $application,
                $equifaxReport,
            ]);

        throw_unless(
            $equifaxReport->report_type === ReportType::Apply || $equifaxReport->report_type === ReportType::CommercialApply,
            new RuntimeException('Report provided is not an Consumer or Commercial Apply Search'),
        );

        return ApplyEquifaxReportData::fromEquifaxReport($equifaxReport);
    }
}
