<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Actions\Applications\LoanSpecificDetails;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\Applications\LoanSpecificDetailsRequest;
use App\Models\Application\Application;

class LoanSpecificDetailsController extends Controller
{
    public function __invoke(
        Application $application,
        LoanSpecificDetails $loanSpecificDetails,
        LoanSpecificDetailsRequest $request,
    ) {
        $this->authorize('update', $application);

        $loanSpecificDetails($application, $request);

        return to_route(
            'inertia.applications.loan-details',
            ['application' => $application->guid]
        )->withNotification(
            NotificationType::Success,
            sprintf('Application "%s" Updated.', $application->applicationName()),
            'You have been redirected to the new application.'
        );
    }
}
