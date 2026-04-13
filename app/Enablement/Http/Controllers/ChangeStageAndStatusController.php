<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\StatusStage;
use App\Enablement\Http\Requests\SaveStageAndStatusRequest;
use App\Enums\Applications\ClosedReason;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Carbon\CarbonImmutable;

class ChangeStageAndStatusController extends Controller
{
    public function __invoke(
        SaveStageAndStatusRequest $request,
        Application $application,
        StatusStage $changeStatusAndStage,
    ) {
        $changeStatusAndStage(
            $application,
            ApplicationStatus::from($request->input('status')),
            ApplicationStage::from($request->input('stage')),
            $request->input('settlementDate') ? new CarbonImmutable($request->input('settlementDate')) : null,
            $request->input('submittedDate') ? new CarbonImmutable($request->input('submittedDate')) : null,
            $request->input('approvedDate') ? new CarbonImmutable($request->input('approvedDate')) : null,
            $request->input('closedDate') ? new CarbonImmutable($request->input('closedDate')) : null,
            $request->input('closedReason') ? ClosedReason::from($request->input('closedReason')) : null,
        );

        return response()->noContent();
    }
}
