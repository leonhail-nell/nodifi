<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Data\Description;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Data\ScoreSeeker\ScoreSeekerData;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ScoreSeekerReportType;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Equifax\Requests\ScoreSeekerFormRequest;
use App\Http\Controllers\Controller;
use App\Jobs\SubmitScoreSeeker;
use App\Models\Application\EquifaxReport;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class ScoreSeekerController extends Controller
{
    #[Operation('Obtain the credit score of an individual')]
    #[Tag('Equifax')]
    #[Request(ScoreSeekerFormRequest::class)]
    #[Response(EquifaxReportData::class)]
    public function __invoke(
        ScoreSeekerFormRequest $request,
    ) {
        $request->user()->can('create', EquifaxReport::class);

        $equifaxReport = $request->user()->equifaxReports()->create([
            'group_id' => $request->user()->default_group_id,
            'report_type' => ReportType::ScoreSeeker,
            'description' => (string) Description::from($request),
            'status' => Status::Pending,
            'score_seeker_report_type' => $request->enum('reportType', ScoreSeekerReportType::class),
            'account_type' => $request->input('accountTypeCode'),
            'enquiry_amount' => $request->input('enquiryAmount'),
            'file_number' => $request->input('fileNumber'),
            'permission_type' => $request->enum('permissionType', PermissionType::class),
            'first_name' => $request->input('firstGivenName'),
            'last_name' => $request->input('familyName'),
        ]);

        SubmitScoreSeeker::dispatch($equifaxReport, ScoreSeekerData::from($request->merge([
            'operatorId' => $request->user()->id,
            'operatorName' => $request->user()->username,
            'clientReference' => $equifaxReport->id,
        ])));

        return EquifaxReportData::from($equifaxReport);
    }
}
