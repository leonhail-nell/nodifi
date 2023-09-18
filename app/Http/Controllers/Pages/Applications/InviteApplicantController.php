<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Actions\Applications\InviteApplicant;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Http\Request;

class InviteApplicantController extends Controller
{
    public function __invoke(Request $request, Application $application, InviteApplicant $inviteApplicant)
    {
        $this->authorize('update', $application);

        $result = $inviteApplicant($application, $request->input('email'));

        if (! $result) {
            return back()->withNotification(
                NotificationType::Error,
                'User Invite Failed',
                'Something went wrong, please try again.'
            );
        }

        return back()->withNotification(
            NotificationType::Success,
            'User Invited',
            'The user has been invited to the application'
        );
    }
}
