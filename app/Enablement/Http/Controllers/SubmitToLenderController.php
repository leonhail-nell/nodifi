<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Actions\Applications\SubmitToLender;
use App\Data\Applications\LenderSubmissionData;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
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

        $application = $submitToLender->__invoke(
            application: $application,
            user: $request->authenticatedUser(),
        );

        /** @var LenderSubmission $lenderSubmission */
        $lenderSubmission = $application->lenderSubmission;

        return LenderSubmissionData::fromLenderSubmission($lenderSubmission);
    }
}
