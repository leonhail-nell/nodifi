<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Data\Applications\LenderSubmissionData;
use App\Features\DirectIntegrations;
use App\Features\NewSubmitViaApi;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final readonly class GetLenderSubmissionController
{
    public function __invoke(
        Request $request,
        Application $application,
        LenderSubmission $lenderSubmission,
    ) {
        /** @var \App\User $user */
        $user = $request->user();

        Gate::allowIf($user->features()->someAreActive([
            NewSubmitViaApi::class,
            DirectIntegrations::class,
        ]));

        Gate::denyIf($application->isCoPilotReferredBy($user));

        return LenderSubmissionData::fromLenderSubmission($lenderSubmission);
    }
}
