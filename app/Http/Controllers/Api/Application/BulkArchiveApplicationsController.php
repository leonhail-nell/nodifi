<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Data\Applications\BulkResultData;
use App\Http\Requests\Api\Applications\BulkApplicationRequest;
use App\Models\Application\Application;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Gate;

final readonly class BulkArchiveApplicationsController
{
    public function __invoke(BulkApplicationRequest $request)
    {
        $applications = Application::whereIn('guid', $request->input('applications'))->get();

        foreach ($applications as $application) {
            Gate::forUser($request->authenticatedUser())->authorize('update', $application);
        }

        $archived = Application::whereIn('guid', $applications->pluck('guid'))
            ->whereNull('archived_at')
            ->update(['archived_at' => Date::now()]);

        return response((new BulkResultData(
            affected: $archived,
        ))->toArray());
    }
}
