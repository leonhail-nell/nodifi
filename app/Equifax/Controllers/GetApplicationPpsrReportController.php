<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Data\Responses\PpsrEquifaxReportData;
use App\Equifax\Enums\ReportType;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use Illuminate\Http\Request;
use RuntimeException;

final readonly class GetApplicationPpsrReportController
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
            $equifaxReport->report_type === ReportType::PpsrSearch,
            new RuntimeException('Report provided is not a PPSR Search'),
        );

        return PpsrEquifaxReportData::fromEquifaxReport($equifaxReport);
    }
}
