<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Enums\ApiGroup;
use App\Equifax\CompanyFileCurrent\Data\CompanyFileCurrentData;
use App\Equifax\CompanyFileCurrent\Requests\CompanyFileCurrentFormRequest;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Http\Controllers\Controller;
use App\Jobs\SubmitCompanyFileCurrent;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\Values\Acn;
use RuntimeException;

class CompanyFileCurrentController extends Controller
{
    #[Operation('Get Company File Current Data to Equifax')]
    #[Tag(ApiGroup::Equifax->value)]
    #[Request(CompanyFileCurrentFormRequest::class)]
    #[Response(EquifaxReportData::class)]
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
