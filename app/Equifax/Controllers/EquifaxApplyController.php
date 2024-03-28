<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Data\Description;
use App\Equifax\Data\EquifaxApply\EquifaxApplyData;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use App\Http\Controllers\Controller;
use App\Jobs\SubmitEquifaxApply;
use App\Models\Application\EquifaxReport;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class EquifaxApplyController extends Controller
{
    #[Operation('Submit an Equifax Apply')]
    #[Tag('Equifax')]
    #[Request(EquifaxApplyFormRequest::class)]
    #[Response(EquifaxReportData::class)]
    public function __invoke(
        EquifaxApplyFormRequest $request,
    ) {
        $request->user()->can('create', EquifaxReport::class);

        $equifaxReport = $request->user()->equifaxReports()->create([
            'group_id' => $request->user()->default_group_id,
            'description' => (string) Description::from($request),
            'status' => Status::Pending,
            'report_type' => ReportType::Apply,
            'account_type' => $request->input('accountTypeCode'),
            'enquiry_amount' => $request->float('enquiryAmount'),
            'file_number' => $request->input('fileNumber'),
            'first_name' => $request->input('firstGivenName'),
            'last_name' => $request->input('familyName'),
        ]);

        SubmitEquifaxApply::dispatch($equifaxReport, EquifaxApplyData::from($request->merge([
            'operatorId' => $request->user()->id,
            'operatorName' => $request->user()->username,
            'clientReference' => $equifaxReport->id,
        ])));

        return EquifaxReportData::from($equifaxReport);
    }
}
