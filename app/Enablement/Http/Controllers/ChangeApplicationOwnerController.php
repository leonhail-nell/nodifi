<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Data\Applications\ApplicationData;
use App\Enablement\Actions\ChangeApplicationOwner;
use App\Enablement\Http\Requests\ChangeApplicationOwnerRequest;
use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Facades\Gate;
use RuntimeException;

final readonly class ChangeApplicationOwnerController
{
    public function __invoke(
        ChangeApplicationOwnerRequest $request,
        Application $application,
        ChangeApplicationOwner $changeApplicationOwner,
    ) {
        Gate::forUser($request->authenticatedUser())
            ->authorize('update', $application);

        throw_unless(
            is_null($application->group?->crm) || $application->group->can_access_new_crm,
            new RuntimeException('Cannot change ownership on an application linked to a crm.'),
        );

        return ApplicationData::fromApplication(
            $changeApplicationOwner->__invoke(
                application: $application,
                owner: User::whereKey($request->input('assignTo'))->firstOrFail(),
            ),
        );
    }
}
