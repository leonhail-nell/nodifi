<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Data\Responses\PersonData;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;
use Illuminate\Http\Request;

final class GetPersonController extends Controller
{
    public function __invoke(
        Request $request,
        Application $application,
        Person $person,
    ) {
        return PersonData::fromPersonApplicationAndUser($person, $application, $request->authenticatedUser());
    }
}
