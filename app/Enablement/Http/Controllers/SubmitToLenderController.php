<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\SubmitToLender;
use App\Data\Applications\ApplicationData;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SubmitToLenderController
{
    public function __invoke(
        Request $request,
        Application $application,
        SubmitToLender $submitToLender,
    ) {
        Gate::denyIf($application->isClosed());

        return ApplicationData::fromApplication(
            $submitToLender(
                request: $request,
                application: $application
            )
        );
    }
}
