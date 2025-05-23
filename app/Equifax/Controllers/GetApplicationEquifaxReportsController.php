<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Data\EquifaxReportRowData;
use App\Models\Application\Application;
use Illuminate\Http\Request;

final readonly class GetApplicationEquifaxReportsController
{
    public function __invoke(
        Request $request,
        Application $application,
    ) {
        return $application->equifaxReports()
            ->latest()
            ->get()
            ->map(EquifaxReportRowData::fromEquifaxReport(...));
    }
}
