<?php

declare(strict_types=1);

namespace App\Calculators\PropertyDevelopmentFundingWorksheets\Controllers;

use App\Calculators\PropertyDevelopmentFundingWorksheets\Data\Input;
use App\Calculators\PropertyDevelopmentFundingWorksheets\Requests\PropertyDevelopmentFundingWorksheetRequest;
use App\Documents\Documents;
use App\Documents\PropertyDevelopmentFundingWorksheet;
use Illuminate\Support\Facades\Auth;

class DownloadPropertyDevelopmentFundingWorksheetController
{
    public function __invoke(
        PropertyDevelopmentFundingWorksheetRequest $request,
        Documents $documents,
    ) {
        return $documents
            ->generatePdf(new PropertyDevelopmentFundingWorksheet(
                input: Input::fromPropertyDevelopmentFundingWorksheetRequest($request),
                logoPath: Auth::user()?->defaultGroup?->logoPath(),
            ))
            ->download();
    }
}
