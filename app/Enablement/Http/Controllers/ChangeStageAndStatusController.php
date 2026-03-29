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
            ApplicationStatus::from($request->status),
            ApplicationStage::from($request->stage),
            $request->settlementDate ? new CarbonImmutable($request->settlementDate) : null,
            $request->submittedDate ? new CarbonImmutable($request->submittedDate) : null,
            $request->approvedDate ? new CarbonImmutable($request->approvedDate) : null,
            $request->closedDate ? new CarbonImmutable($request->closedDate) : null,
            $request->closedReason ? ClosedReason::from($request->closedReason) : null,
        );

        return response()->noContent();
    }
}
