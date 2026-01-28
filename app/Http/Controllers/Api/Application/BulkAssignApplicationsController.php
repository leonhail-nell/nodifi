<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Data\Applications\BulkResultData;
use App\Http\Requests\Api\Applications\BulkAssignRequest;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Gate;

final readonly class BulkAssignApplicationsController
{
    public function __invoke(BulkAssignRequest $request)
    {
        $applications = Application::whereIn('guid', $request->input('applications'))->get();

        foreach ($applications as $application) {
            Gate::forUser($request->authenticatedUser())->authorize('update', $application);
        }

        $assigned = Application::whereIn('guid', $applications->pluck('guid'))
            ->update(['owner_user_id' => $request->input('owner_user_id')]);

        return response((new BulkResultData(
            affected: $assigned,
        ))->toArray());
    }
}
