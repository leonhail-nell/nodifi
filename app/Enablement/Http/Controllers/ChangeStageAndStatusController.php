<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\StatusStage;
use App\Enablement\Http\Requests\SaveStageAndStatusRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;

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
        );

        return response()->noContent();
    }
}
