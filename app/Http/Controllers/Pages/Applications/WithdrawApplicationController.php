<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Actions\Applications\Withdraw;
use App\Data\Applications\ApplicationListData;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\Applications\WithdrawApplicationRequest;
use App\Models\Application\Application;
use Inertia\Inertia;

class WithdrawApplicationController extends Controller
{
    public function __invoke(
        WithdrawApplicationRequest $request,
        Application $application,
        Withdraw $withdraw,
    ) {
        $this->authorize('update', $application);

        $withdraw(
            $application,
            $request->user(),
            $request->message
        );

        return redirect()
            ->route('inertia.applications.submissions')
            ->withNotification(
                NotificationType::Success,
                'Withdraw Request Sent',
                sprintf(
                    'A request to withdraw application %s has been sent to the referral hub.',
                    $application->applicationName()
                )
            );
    }

    public function show(Application $application)
    {
        $this->authorize('update', $application);

        return Inertia::render('Applications/WithdrawPage', [
            'application' => ApplicationListData::from($application),
        ]);
    }
}
