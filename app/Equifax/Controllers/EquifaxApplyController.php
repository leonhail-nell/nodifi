<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Actions\CreateEquifaxReport;
use App\Equifax\Data\EquifaxReportData;
use App\Equifax\Data\Requests\ApplyFormInput;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\ReportType;
use App\Equifax\Requests\EquifaxApplyFormRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\EquifaxReport;

final class EquifaxApplyController extends Controller
{
    public function __invoke(
        EquifaxApplyFormRequest $request,
        CreateEquifaxReport $createEquifaxReport,
    ) {
        ($user = $request->authenticatedUser())
            ->can('create', EquifaxReport::class);

        return EquifaxReportData::fromModel(
            $createEquifaxReport->__invoke(
                owner: $user,
                reportType: $request->enum('permissionType', PermissionType::class)?->toReportType() ?: ReportType::Apply,
                request: ApplyFormInput::fromEquifaxApplyFormRequest($request),
                description: $request->description(),
            )
        );
    }
}
