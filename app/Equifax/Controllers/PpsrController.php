<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Actions\CreateEquifaxReport;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Data\Requests\PpsrFormInput;
use App\Equifax\Enums\ReportType;
use App\Equifax\Requests\PpsrFormRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\EquifaxReport;
use Illuminate\Support\Str;

final class PpsrController extends Controller
{
    public function __invoke(
        PpsrFormRequest $request,
        CreateEquifaxReport $createEquifaxReport,
    ) {
        ($user = $request->authenticatedUser())
            ->can('create', EquifaxReport::class);

        return EquifaxReportData::fromModel($createEquifaxReport->__invoke(
            owner: $user,
            reportType: ReportType::PpsrSearch,
            request: PpsrFormInput::fromPpsrFormRequest($request),
            name: Str::headline($request->input('collateralClass', '')),
            description: $request->description(),
        ));
    }
}
