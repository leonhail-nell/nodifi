<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Actions\Applications\Close;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\Applications\CloseApplicationRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStage;

class CloseApplicationController extends Controller
{
    public function __invoke(
        CloseApplicationRequest $request,
        Application $application,
        Close $close,
    ) {
        $this->authorize('update', $application);

        $close(
            $application,
            $request->stage === ApplicationStage::won()->value
        );

        return back()->withNotification(
            NotificationType::Success,
            sprintf('Application %s Closed', $application->applicationName()),
            'It is now visible in the MyApps settled/lost tabs.'
        );
    }
}
