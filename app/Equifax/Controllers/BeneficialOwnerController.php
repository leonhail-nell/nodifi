<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Enums\ApiGroup;
use App\Equifax\BeneficialOwner\Data\BeneficialOwnerData;
use App\Equifax\BeneficialOwner\Requests\BeneficialOwnerFormRequest;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Http\Controllers\Controller;
use App\Jobs\SubmitBeneficialOwner;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\Values\Acn;
use RuntimeException;

class BeneficialOwnerController extends Controller
{
    #[Operation('Get Company Beneficial Owner Data to Equifax')]
    #[Tag(ApiGroup::Equifax->value)]
    #[Request(BeneficialOwnerFormRequest::class)]
    #[Response(EquifaxReportData::class)]
    public function __invoke(
        BeneficialOwnerFormRequest $request,
    ) {
        $equifaxReport = $request->user()?->equifaxReports()->create([
            'group_id' => $request->user()?->default_group_id,
            'status' => Status::Pending,
            'report_type' => $report = ReportType::CompanyBeneficialOwnership,
            'price' => $report->toProduct()->price(),
            'form_request' => $request->validated(),
            'description' => 'ACN: '.Acn::make($request->input('acn'))->toString(true),
        ]);

        if (blank($equifaxReport)) {
            throw new RuntimeException('Failed to create Equifax report.');
        }

        SubmitBeneficialOwner::dispatch($equifaxReport, BeneficialOwnerData::fromRequest($request));

        return EquifaxReportData::from($equifaxReport);
    }
}
