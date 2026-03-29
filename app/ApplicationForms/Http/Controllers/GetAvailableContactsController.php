<?php

declare(strict_types=1);

namespace App\ApplicationForms\Http\Controllers;

use App\ApplicationForms\Actions\GetAvailableContacts;
use App\ApplicationForms\Http\Requests\GetAvailableContactsRequest;
use App\Data\ApplicableEntityData;
use App\Models\Application\Application;
use App\Models\Application\Part;

final readonly class GetAvailableContactsController
{
    public function __invoke(
        GetAvailableContactsRequest $request,
        Application $application,
        GetAvailableContacts $getAvailableContacts,
    ) {
        return $getAvailableContacts->__invoke(
            application: $application,
            brokerGroup: $application->groupOrFail(),
            isNodifiUser: $request->authenticatedUser()->isNodifiUser(),
            excludeRootIndividuals: $request->boolean('excludeRootIndividuals'),
            firstName: $request->input('firstName'),
            lastName: $request->input('lastName'),
            phone: $request->input('phone'),
            email: $request->input('email'),
            parentPart: $request->filled('parentPartId')
                ? Part::findOrFail($request->string('parentPartId')->value())
                : null,
            partKindId: $request->input('partKindId'),
        )
            ->map(ApplicableEntityData::fromPersonOrRow(...))
            ->all();
    }
}
