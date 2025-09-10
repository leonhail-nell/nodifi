<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Applications\SubmitCustomerApplication;
use App\Data\Applications\Customer\IndividualApplicationData;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final readonly class SubmitCustomerApplicationController
{
    public function __invoke(
        Request $request,
        Application $application,
        SubmitCustomerApplication $submitCustomerApplication,
    ) {
        /** @var \App\Models\Application\Person|null $clientPerson */
        $clientPerson = $application->users()
            ->where('user_id', $request->authenticatedUser()->id)
            ->first()
            ?->pivot
            ?->person;

        abort_if(is_null($clientPerson), Response::HTTP_FORBIDDEN);

        $updatedApplication = $submitCustomerApplication->__invoke($application, $clientPerson);

        return IndividualApplicationData::fromApplicationAndPerson($updatedApplication, $clientPerson);
    }
}
