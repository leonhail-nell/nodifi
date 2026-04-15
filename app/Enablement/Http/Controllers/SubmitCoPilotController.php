<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Data\Applications\ApplicationData;
use App\Enablement\Actions\SubmitCoPilot;
use App\Models\Application\Application;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final readonly class SubmitCoPilotController
{
    public function __invoke(
        Request $request,
        Application $application,
        SubmitCoPilot $submitCoPilot,
    ) {
        /** @var User $referrer */
        $referrer = $request->user();

        Gate::allowIf($referrer->canSubmitCoPilot());

        return ApplicationData::fromApplication(
            $submitCoPilot(
                $application,
                $referrer
            ),
        );
    }
}
