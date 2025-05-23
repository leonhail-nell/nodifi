<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Actions\CreateEquifaxReport;
use App\Equifax\CompanyFileCurrent\Requests\CompanyFileCurrentFormRequest;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Data\Requests\BusinessFormInput;
use App\Equifax\Enums\ReportType;
use App\Http\Controllers\Controller;
use App\Models\Application\EquifaxReport;
use App\Values\Acn;

class CompanyFileCurrentController extends Controller
{
    public function __invoke(
        CompanyFileCurrentFormRequest $request,
        CreateEquifaxReport $createEquifaxReport,
    ) {
        ($user = $request->authenticatedUser())
            ->can('create', EquifaxReport::class);

        return EquifaxReportData::fromModel(
            $createEquifaxReport->__invoke(
                owner: $user,
                reportType: ReportType::CompanyFileCurrent,
                request: BusinessFormInput::fromCompanyFileCurrentFormRequest($request),
                description: 'ACN: '.Acn::make($request->input('acn'))->toString(true),
            )
        );
    }
}
