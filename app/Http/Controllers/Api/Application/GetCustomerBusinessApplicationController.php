<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Data\Applications\Customer\BusinessApplicationData;
use App\Models\Application\Application;
use App\Models\Application\ApplicationUser;
use Illuminate\Http\Request;

final readonly class GetCustomerBusinessApplicationController
{
    public function __invoke(
        Request $request,
        Application $application,
    ) {
        /** @var \App\Models\Application\Person|null $clientPerson */
        $clientPerson = ApplicationUser::with('person')
            ->where('application_id', $application->id)
            ->where('user_id', $request->authenticatedUser()->id)
            ->first()
            ?->person;

        abort_if(is_null($clientPerson), 403);

        return BusinessApplicationData::fromApplicationAndPerson($application, $clientPerson);
    }
}
