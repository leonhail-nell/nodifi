<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Controllers;

use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\StatementsOfPosition\Requests\StatementOfPositionRequest;
use App\Calculators\StatementsOfPosition\StatementOfPosition;
use App\Http\Controllers\Controller;

class CalculateStatementOfPositionController extends Controller
{
    public function __invoke(
        StatementOfPosition $statementOfPosition,
        StatementOfPositionRequest $request,
    ) {
        return response(
            $statementOfPosition(Input::fromRequest($request))
        );
    }
}
