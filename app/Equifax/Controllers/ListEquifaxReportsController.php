<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Requests\ListEquifaxReportsRequest;
use Spatie\LaravelData\PaginatedDataCollection;

class ListEquifaxReportsController
{
    public function __invoke(ListEquifaxReportsRequest $request)
    {
        return EquifaxReportData::collect(
            $request->user()->defaultGroup->equifaxReports()
                ->forUser($request->string('user'))
                ->forReportType($request->enum('reportType', ReportType::class))
                ->forRange($request->date('dateFrom'), $request->date('dateTo'))
                ->latest()
                ->paginate(
                    perPage: min($request->input('per_page') ?: 30, 100),
                    page: $request->page()
                ),
            PaginatedDataCollection::class
        );
    }
}
