<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Actions\CreateEquifaxReport;
use App\Equifax\Data\Requests\PpsrFormInput;
use App\Equifax\Data\Responses\PpsrEquifaxReportData;
use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\SerialNumberType;
use App\Equifax\Requests\PpsrFormRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use Illuminate\Support\Str;

final class SubmitApplicationPpsrController extends Controller
{
    public function __invoke(
        PpsrFormRequest $request,
        Application $application,
        CreateEquifaxReport $createEquifaxReport,
    ) {
        ($user = $request->authenticatedUser())
            ->can('create', EquifaxReport::class);

        return PpsrEquifaxReportData::fromEquifaxReport($createEquifaxReport->__invoke(
            owner: $user,
            reportType: ReportType::PpsrSearch,
            request: PpsrFormInput::fromPpsrFormRequest($request),
            name: Str::headline($request->input('collateralClass', '')),
            description: vsprintf('%s: %s', [
                ($type = $request->input('numberType', 'Registration')) !== SerialNumberType::Vin->value && $type !== SerialNumberType::Hin->value
                        ? Str::headline($type)
                        : $type,
                $request->input('searchTerm'),
            ]),
            application: $application,
            for: $request->purchase(),
        ));
    }
}
