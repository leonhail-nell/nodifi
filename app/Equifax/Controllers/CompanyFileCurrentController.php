<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\CompanyFileCurrent\Data\CompanyFileCurrentData;
use App\Equifax\CompanyFileCurrent\Requests\CompanyFileCurrentFormRequest;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Http\Controllers\Controller;
use App\Jobs\SubmitCompanyFileCurrent;
use App\Values\Acn;
use RuntimeException;

class CompanyFileCurrentController extends Controller
{
    public function __invoke(
        CompanyFileCurrentFormRequest $request,
    ) {
        $equifaxReport = $request->user()?->equifaxReports()->create([
            'group_id' => $request->user()?->default_group_id,
            'status' => Status::Pending,
            'report_type' => $report = ReportType::CompanyFileCurrent,
            'price' => $report->toProduct()->price(),
            'form_request' => $request->validated(),
            'description' => 'ACN: '.Acn::make($request->input('acn'))->toString(true),
        ]);

        if (blank($equifaxReport)) {
            throw new RuntimeException('Failed to create Equifax report.');
        }

        SubmitCompanyFileCurrent::dispatch($equifaxReport, CompanyFileCurrentData::fromRequest($request));

        return EquifaxReportData::from($equifaxReport);
    }
}
