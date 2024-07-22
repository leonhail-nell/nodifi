<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Enums\ApiGroup;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Requests\ListEquifaxReportsRequest;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class ListEquifaxReportsController
{
    #[Operation('List Equifax Reports')]
    #[Tag(ApiGroup::Equifax->value)]
    #[Request(ListEquifaxReportsRequest::class)]
    #[Response(EquifaxReportData::class, isCollection: true, isPaginated: true)]
    public function __invoke(ListEquifaxReportsRequest $request)
    {
        return EquifaxReportData::collection(
            $request->user()->defaultGroup->equifaxReports()
                ->forUser($request->string('user'))
                ->forReportType($request->enum('reportType', ReportType::class))
                ->forRange($request->date('dateFrom'), $request->date('dateTo'))
                ->latest()
                ->paginate(
                    perPage: min($request->input('per_page') ?: 30, 100),
                    page: $request->page()
                )
        );
    }
}
