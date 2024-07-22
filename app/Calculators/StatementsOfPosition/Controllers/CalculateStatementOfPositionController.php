<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Controllers;

use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\StatementsOfPosition\Data\Output;
use App\Calculators\StatementsOfPosition\Requests\StatementOfPositionRequest;
use App\Calculators\StatementsOfPosition\StatementOfPosition;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculateStatementOfPositionController extends Controller
{
    #[Operation('Calculate Statement Of Position')]
    #[Tag(ApiGroup::Tools->value)]
    #[Request(StatementOfPositionRequest::class)]
    #[Response(Output::class)]
    public function __invoke(
        StatementOfPosition $statementOfPosition,
        StatementOfPositionRequest $request,
    ) {
        return response(
            $statementOfPosition(Input::fromRequest($request))
        );
    }
}
