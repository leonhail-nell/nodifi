<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Enums\ApiGroup;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\Status;
use App\Equifax\Ppsr\Data\RegistrationNumberBodyData;
use App\Equifax\Ppsr\Data\SerialNumberBodyData;
use App\Equifax\Requests\PpsrFormRequest;
use App\Equifax\SaloonRequests\PpsrRegistrationNumberRequest;
use App\Equifax\SaloonRequests\PpsrSerialNumberRequest;
use App\Http\Controllers\Controller;
use App\Jobs\SubmitPpsr;
use App\Models\Application\EquifaxReport;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class PpsrController extends Controller
{
    #[Operation('Submit Ppsr')]
    #[Tag(ApiGroup::Equifax->value)]
    #[Request(PpsrFormRequest::class)]
    #[Response(EquifaxReportData::class)]
    public function __invoke(
        PpsrFormRequest $request,
    ) {
        $request->user()->can('create', EquifaxReport::class);

        $equifaxReport = $request->user()->equifaxReports()->create([
            'group_id' => $request->user()->default_group_id,
            'status' => Status::Pending,
            'report_type' => $report = ReportType::PpsrSearch,
            'price' => $report->toProduct()->price(),
            'form_request' => $request->validated(),
            'description' => $request->description(),
        ]);

        $request->merge(['customersRequestMessageId' => (string) $equifaxReport->id]);

        SubmitPpsr::dispatch(
            $equifaxReport,
            self::resolvePpsrRequest($request, $equifaxReport)
        );

        return EquifaxReportData::fromModel($equifaxReport);
    }

    private static function resolvePpsrRequest(PpsrFormRequest $request, EquifaxReport $equifaxReport)
    {
        return match ($request->enum('searchMethod', SearchMethod::class)) {
            SearchMethod::SerialNumber => new PpsrSerialNumberRequest(
                SerialNumberBodyData::fromPpsrFormRequest($request),
                $equifaxReport
            ),
            SearchMethod::RegistrationNumber => new PpsrRegistrationNumberRequest(
                RegistrationNumberBodyData::fromPpsrFormRequest($request),
                $equifaxReport
            )
        };
    }
}
