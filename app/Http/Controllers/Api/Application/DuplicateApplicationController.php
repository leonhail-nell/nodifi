<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Applications\CloneApplication;
use App\Data\Applications\ApplicationRowData;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final readonly class DuplicateApplicationController
{
    public function __invoke(
        Request $request,
        Application $application,
        CloneApplication $cloneApplication,
    ) {
        Gate::forUser($request->authenticatedUser())
            ->authorize('update', $application);

        return ApplicationRowData::fromApplication(
            $cloneApplication($application)
        );
    }
}
