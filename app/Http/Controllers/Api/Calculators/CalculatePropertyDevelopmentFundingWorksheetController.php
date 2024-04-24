<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Calculators;

use App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Input;
use App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Output;
use App\Calculators\PropertyDevelopmentFundingWorksheet\PropertyDevelopmentFundingWorksheet;
use App\Calculators\PropertyDevelopmentFundingWorksheet\Requests\PropertyDevelopmentFundingWorksheetRequest;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculatePropertyDevelopmentFundingWorksheetController extends Controller
{
    #[Operation('Get Property Development Funding Worksheet')]
    #[Tag('Calculators')]
    #[Request(PropertyDevelopmentFundingWorksheetRequest::class)]
    #[Response(Output::class)]
    public function __invoke(
        PropertyDevelopmentFundingWorksheet $propertyDevelopmentFundingWorksheet,
        PropertyDevelopmentFundingWorksheetRequest $request,
    ) {
        return response($propertyDevelopmentFundingWorksheet(
            Input::fromPropertyDevelopmentFundingWorksheetRequest($request)
        ));
    }
}
