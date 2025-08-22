<?php

declare(strict_types=1);

namespace App\ClientPortal\Http\Controllers;

use App\ClientPortal\Actions\RevokeAccessToApplication;
use App\ClientPortal\Http\Requests\RevokeApplicationAccessRequest;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Support\Facades\Gate;

final readonly class RevokeApplicationAccessController
{
    public function __invoke(
        RevokeApplicationAccessRequest $request,
        Application $application,
        RevokeAccessToApplication $revokeAccessToApplication,
    ) {
        Gate::forUser($request->authenticatedUser())
            ->authorize('update', $application);

        $revokeAccessToApplication->__invoke(
            person: Person::whereKey($request->input('person'))->firstOrFail(),
            application: $application
        );

        return response()->noContent();
    }
}
