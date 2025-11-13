<?php

declare(strict_types=1);

namespace App\ClientPortal\Http\Controllers;

use App\ClientPortal\Actions\UpdateClientPortalConfiguration;
use App\ClientPortal\Data\Responses\ClientPortalConfigurationData;
use App\ClientPortal\Http\Requests\SendOrUpdateClientPortalConfigurationRequest;
use App\Models\Application\Application;
use App\Models\Application\Person;

final readonly class UpdateClientPortalConfigurationController
{
    public function __invoke(
        SendOrUpdateClientPortalConfigurationRequest $request,
        Application $application,
        UpdateClientPortalConfiguration $updateClientPortalConfiguration,
    ) {
        return ClientPortalConfigurationData::fromPerson($updateClientPortalConfiguration->__invoke(
            application: $application,
            person: Person::where('id', $request->input('personId'))->firstOrFail(),
            factFindEnabled: $request->boolean('factFindEnabled'),
            bankStatementRequests: $request->bankStatementRequests(),
            documentCollectionEnabled: $request->boolean('documentCollectionEnabled'),
            individuals: $request->individuals(),
            entities: $request->entities(),
        ));
    }
}
