<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Calculators;

use App\Calculators\PropertyDevelopmentFundingWorksheet\Data\Input;
use App\Calculators\PropertyDevelopmentFundingWorksheet\Requests\PropertyDevelopmentFundingWorksheetRequest;
use App\Documents\Documents;
use App\Documents\PropertyDevelopmentFundingWorksheet;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Support\Facades\Auth;

class DownloadPropertyDevelopmentFundingWorksheetController
{
    #[Operation('Download Property Development Funding Worksheet')]
    #[Tag('Calculators')]
    #[Request(PropertyDevelopmentFundingWorksheetRequest::class)]
    #[Response(
        description: 'A download response containing the PDF.',
        type: 'application/pdf'
    )]
    public function __invoke(
        PropertyDevelopmentFundingWorksheetRequest $request,
        Documents $documents,
    ) {
        return $documents
            ->generatePdf(new PropertyDevelopmentFundingWorksheet(
                calculatorName: $request->calculatorName ?: '',
                input: Input::fromPropertyDevelopmentFundingWorksheetRequest($request),
                logoPath: Auth::user()?->defaultGroup?->logoPath(),
            ))
            ->download();
    }
}
