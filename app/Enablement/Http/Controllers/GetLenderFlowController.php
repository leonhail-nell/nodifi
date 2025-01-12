<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\GetLenderFlow;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GetLenderFlowController
{
    public function __invoke(
        Request $request,
        Application $application,
        GetLenderFlow $getLenderFlow,
    ) {
        Gate::denyIf($application->isClosed());

        return $getLenderFlow(
            request: $request,
            application: $application
        );
    }
}
