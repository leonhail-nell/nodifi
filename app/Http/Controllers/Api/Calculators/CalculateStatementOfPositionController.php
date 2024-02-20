<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Calculators;

use App\Calculators\StatementOfPosition\Data\Input;
use App\Calculators\StatementOfPosition\Data\Output;
use App\Calculators\StatementOfPosition\Requests\StatementOfPositionRequest;
use App\Calculators\StatementOfPosition\StatementOfPosition;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculateStatementOfPositionController extends Controller
{
    #[Operation('Calculate StatementOfPosition')]
    #[Tag('Calculators')]
    #[Request(StatementOfPositionRequest::class)]
    #[Response(Output::class)]
    public function __invoke(
        StatementOfPosition $statementOfPosition,
        StatementOfPositionRequest $request,
    ) {
        return response($statementOfPosition(
            Input::fromRequest($request))
        );
    }
}
