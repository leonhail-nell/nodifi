<?php

declare(strict_types=1);

namespace App\ClientPortal\Http\Controllers;

use App\ClientPortal\Actions\ProvisionClientPortalUser;
use App\Enablement\Http\Requests\SendClientPortalInviteRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;

class SendClientPortalInviteController extends Controller
{
    public function __invoke(SendClientPortalInviteRequest $request, Application $application, ProvisionClientPortalUser $provisionClientPortalUser)
    {
        $provisionClientPortalUser->__invoke(
            person: Person::where('id', $request->input('personId'))->firstOrFail(),
            brokerUser: $request->authenticatedUser(),
            application: $application,
            factFindEnabled: $request->boolean('factFindEnabled'),
        );

        return response()->noContent();
    }
}
