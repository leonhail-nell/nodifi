<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Controllers;

use App\ApplicationForms\People\Actions\RemovePersonFromLoan;
use App\Models\Application\Application;
use App\Models\Application\Person;

class RemovePersonController
{
    public function __invoke(
        Application $application,
        Person $person,
        RemovePersonFromLoan $removePersonFromLoan,
    ) {
        $removePersonFromLoan($person);

        return response()->noContent();
    }
}
