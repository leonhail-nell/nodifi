<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Data\Applications\LenderSubmissionData;
use App\Models\Application\Application;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

final readonly class GetLenderSubmissionsController
{
    public function __invoke(
        Request $request,
        Application $application,
    ) {
        /** @var User $user */
        $user = $request->user();

        Gate::denyIf($application->isCoPilotReferredBy($user));

        return $application
            ->lenderSubmissions()
            ->orderByDesc('created_at')
            ->get()
            ->map(LenderSubmissionData::fromLenderSubmission(...));
    }
}
