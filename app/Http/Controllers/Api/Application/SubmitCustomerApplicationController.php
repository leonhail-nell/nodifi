<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Applications\SubmitCustomerApplication;
use App\Data\Applications\Customer\ApplicationData;
use App\Models\Application\Application;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

final readonly class SubmitCustomerApplicationController
{
    public function __invoke(
        Request $request,
        Application $application,
        SubmitCustomerApplication $submitCustomerApplication,
    ) {
        throw_if(
            is_null($clientPerson = $application->findPersonByCustomerUser($request->authenticatedUser())),
            new AuthorizationException()
        );

        $updatedApplication = $submitCustomerApplication->__invoke($application, $clientPerson);

        return ApplicationData::fromApplication($updatedApplication);
    }
}
