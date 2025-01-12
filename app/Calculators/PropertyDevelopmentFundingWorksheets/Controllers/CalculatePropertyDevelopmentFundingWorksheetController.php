<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Controllers;

use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input;
use App\Calculators\PropertyDevelopmentFundingWorksheets\PropertyDevelopmentFundingWorksheet;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Requests\PropertyDevelopmentFundingWorksheetRequest;
use App\Http\Controllers\Controller;

class CalculatePropertyDevelopmentFundingWorksheetController extends Controller
{
    public function __invoke(
        PropertyDevelopmentFundingWorksheet $propertyDevelopmentFundingWorksheet,
        PropertyDevelopmentFundingWorksheetRequest $request,
    ) {
        return response($propertyDevelopmentFundingWorksheet(
            Input::fromPropertyDevelopmentFundingWorksheetRequest($request)
        ));
    }
}
