<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Controllers;

use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\StatementsOfPosition\Requests\StatementOfPositionRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Models\Application\Person;

final class PrefillPersonAssetsLiabilitiesController extends Controller
{
    public function __invoke(
        StatementOfPositionRequest $request,
        Application $application,
        Person $person,
    ) {
        return Input::fromRequest($request)
            ->merge(Input::fromPerson($person));
    }
}
