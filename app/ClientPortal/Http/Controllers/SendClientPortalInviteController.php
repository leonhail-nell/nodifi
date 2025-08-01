<?php

declare(strict_types=1);

namespace App\ClientPortal\Http\Controllers;

use App\ClientPortal\Actions\ProvisionClientPortalUser;
use App\Enablement\Http\Requests\SendClientPortalInviteRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;
use RuntimeException;

class SendClientPortalInviteController extends Controller
{
    public function __invoke(SendClientPortalInviteRequest $request, Application $application, ProvisionClientPortalUser $provisionClientPortalUser)
    {
        throw_unless(
            filled($defaultGroup = $request->authenticatedUser()->defaultGroup),
            new RuntimeException('User does not have a default group.'),
        );

        $provisionClientPortalUser->__invoke(
            person: Person::where('id', $request->input('personId'))->firstOrFail(),
            group: $defaultGroup,
            brokerUser: $request->authenticatedUser(),
            application: $application,
        );

        return response()->noContent();
    }
}
