<?php

declare(strict_types=1);

namespace App\ClientPortal\Http\Controllers;

use App\ClientPortal\Actions\ProvisionClientPortalUser;
use App\ClientPortal\Actions\SaveBankStatementRequests;
use App\ClientPortal\Http\Requests\SendOrUpdateClientPortalConfigurationRequest;
use App\Models\Application\Application;
use App\Models\Application\Person;

final readonly class SendClientPortalInviteController
{
    public function __invoke(
        SendOrUpdateClientPortalConfigurationRequest $request,
        Application $application,
        ProvisionClientPortalUser $provisionClientPortalUser,
        SaveBankStatementRequests $saveBankStatementRequests,
    ) {
        $provisionClientPortalUser->__invoke(
            person: $person = Person::where('id', $request->input('personId'))->firstOrFail(),
            brokerUser: $request->authenticatedUser(),
            application: $application,
            factFindEnabled: $request->boolean('factFindEnabled'),
        );

        $saveBankStatementRequests->__invoke(
            application: $application,
            person: $person,
            bankStatementRequests: $request->bankStatementRequests()
        );

        return response()->noContent();
    }
}
