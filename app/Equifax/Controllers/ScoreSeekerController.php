<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Data\ScoreSeeker\ScoreSeekerData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use App\Http\Controllers\Controller;
use App\Jobs\SubmitScoreSeeker;
use App\Models\Application\EquifaxReport;

class ScoreSeekerController extends Controller
{
    public function __invoke(
        ScoreSeekerFormRequest $request,
    ) {
        $request->user()->can('create', EquifaxReport::class);

        $equifaxReport = $request->user()->equifaxReports()->create([
            'group_id' => $request->user()->default_group_id,
            'report_type' => $report = ReportType::ScoreSeeker,
            'status' => Status::Pending,
            'price' => $report->toProduct()->price(),
            'form_request' => $request->validated(),
            'description' => $request->description(),
        ]);

        SubmitScoreSeeker::dispatch($equifaxReport, ScoreSeekerData::from($request->merge([
            'operatorId' => $request->user()->id,
            'clientReference' => $equifaxReport->id,
        ])));

        return EquifaxReportData::from($equifaxReport);
    }
}
