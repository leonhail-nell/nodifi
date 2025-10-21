<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Data\Applications\LenderSubmissionData;
use App\Features\DirectIntegrations;
use App\Features\NewSubmitViaApi;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final readonly class GetLenderSubmissionsController
{
    public function __invoke(
        Request $request,
        Application $application,
    ) {
        /** @var \App\User $user */
        $user = $request->user();

        Gate::allowIf($user->features()->someAreActive([
            NewSubmitViaApi::class,
            DirectIntegrations::class,
        ]));

        Gate::denyIf($application->isCoPilotReferredBy($user));

        return $application
            ->lenderSubmissions()
            ->orderByDesc('created_at')
            ->get()
            ->map(LenderSubmissionData::fromLenderSubmission(...));
    }
}
