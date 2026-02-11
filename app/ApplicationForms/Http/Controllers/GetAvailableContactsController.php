<?php

declare(strict_types=1);

namespace App\ApplicationForms\Http\Controllers;

use App\ApplicationForms\Actions\GetAvailableContacts;
use App\ApplicationForms\Http\Requests\GetAvailableContactsRequest;
use App\Models\Application\Application;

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
            firstName: $request->input('firstName'),
            middleName: $request->input('middleName'),
            lastName: $request->input('lastName'),
            phone: $request->input('phone'),
            email: $request->input('email'),
        );
    }
}
