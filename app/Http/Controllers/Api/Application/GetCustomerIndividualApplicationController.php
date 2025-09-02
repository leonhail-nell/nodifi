<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Data\Applications\Customer\IndividualApplicationData;
use App\Models\Application\Application;
use App\Models\Application\ApplicationUser;
use Illuminate\Http\Request;

final readonly class GetCustomerIndividualApplicationController
{
    public function __invoke(
        Request $request,
        Application $application,
    ) {
        abort_if(is_null(
            $clientPerson = ApplicationUser::with('person')
                ->where('application_id', $application->id)
                ->where('user_id', $request->authenticatedUser()->id)
                ->first()
                ?->person
        ),
            403
        );

        return IndividualApplicationData::fromApplicationAndPerson($application, $clientPerson);
    }
}
