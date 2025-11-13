<?php

declare(strict_types=1);

namespace App\ClientPortal\Http\Controllers;

use App\ClientPortal\Actions\CreateOrSyncDocumentCollectionRequest;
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
        CreateOrSyncDocumentCollectionRequest $createOrSyncDocumentCollectionRequest,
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

        $createOrSyncDocumentCollectionRequest->__invoke(
            application: $application,
            recipient: $person,
            clientPortalAccessible: $request->boolean('documentCollectionEnabled'),
            individuals: $request->individuals(),
            entities: $request->entities(),
        );

        return response()->noContent();
    }
}
