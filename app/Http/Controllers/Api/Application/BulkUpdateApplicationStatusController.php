<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Applications\StatusStage;
use App\Data\Applications\BulkResultData;
use App\Http\Requests\Api\Applications\BulkUpdateStatusRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Support\Facades\Gate;

final readonly class BulkUpdateApplicationStatusController
{
    public function __invoke(
        BulkUpdateStatusRequest $request,
        StatusStage $changeStatusAndStage,
    ) {
        $applications = Application::whereIn('guid', $request->input('applications'))->get();

        foreach ($applications as $application) {
            Gate::forUser($request->authenticatedUser())->authorize('update', $application);
        }

        $affected = 0;
        $status = ApplicationStatus::from($request->input('status'));
        $stage = ApplicationStage::from($request->input('stage'));

        foreach ($applications as $application) {
            $changeStatusAndStage(
                $application,
                $status,
                $stage,
                settlementDate: null,
                submittedDate: null,
                approvedDate: null,
                closedDate: null,
                closedReason: null,
            );
            $affected++;
        }

        return new BulkResultData(
            affected: $affected,
        );
    }
}
