<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Actions\Applications\StatusStage;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\Applications\StatusStageRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;

class StatusStageController extends Controller
{
    public function __construct(private StatusStage $statusStage) {}

    public function __invoke(
        Application $application,
        StatusStageRequest $request,
    ) {
        $this->authorize('update', $application);

        $this->statusStage->__invoke($application, ApplicationStatus::from($request->status), ApplicationStage::from($request->stage), $request->settlement_date);

        return back()->withNotification(
            NotificationType::Success,
            sprintf('Application "%s" Updated', $application->applicationName()),
            sprintf('Transition to %s %s', $request->status, $request->stage)
        );
    }
}
