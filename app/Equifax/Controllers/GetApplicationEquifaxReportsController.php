<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Data\EquifaxReportRowData;
use App\Equifax\Requests\GetApplicationEquifaxReportsRequest;
use App\Models\Application\Application;
use Illuminate\Support\Collection;

final readonly class GetApplicationEquifaxReportsController
{
    public function __invoke(
        GetApplicationEquifaxReportsRequest $request,
        Application $application,
    ): Collection {
        $reports = $request->entity()
            ? $request->entity()->equifaxReports()
            : $application->equifaxReports();

        return $reports
            ->latest()
            ->get()
            ->map(EquifaxReportRowData::fromEquifaxReport(...));
    }
}
