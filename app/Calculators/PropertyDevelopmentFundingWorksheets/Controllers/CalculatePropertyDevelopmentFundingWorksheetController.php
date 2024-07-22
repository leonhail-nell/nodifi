<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Controllers;

use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Output;
use App\Calculators\PropertyDevelopmentFundingWorksheets\PropertyDevelopmentFundingWorksheet;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Requests\PropertyDevelopmentFundingWorksheetRequest;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class CalculatePropertyDevelopmentFundingWorksheetController extends Controller
{
    #[Operation('Get Property Development Funding Worksheet')]
    #[Tag(ApiGroup::Tools->value)]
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
