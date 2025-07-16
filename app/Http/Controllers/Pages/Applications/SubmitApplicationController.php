<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Actions\Applications\SubmitToLender;
use App\Enablement\Actions\SubmitCoPilot;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Http\Request;

class SubmitApplicationController extends Controller
{
    public function __invoke(
        Request $request,
        Application $application,
        SubmitToLender $submitToLender,
        SubmitCoPilot $submitCoPilot,
    ) {
        $this->authorize('update', $application);

        $result = $request->input('lenderSubmission') ? $submitToLender($request, $application) : $submitCoPilot->__invoke($application, referrer: $request->authenticatedUser());

        if (! $result) {
            return back()->withNotification(
                NotificationType::Error,
                'Application Submission Failed',
                'Something went wrong, please try again.'
            );
        }

        return back()->withNotification(
            NotificationType::Success,
            'Application Submitted',
            'The application has been submitted'
        );
    }
}
