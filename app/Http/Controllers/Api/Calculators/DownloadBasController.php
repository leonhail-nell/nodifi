<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Calculators;

use App\Calculators\BasCalculator;
use App\Calculators\Data\Bas\BasCalculatorInput;
use App\Calculators\Requests\BasCalculatorRequest;
use App\Documents\BusinessActivityStatement;
use App\Documents\Documents;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class DownloadBasController
{
    #[Operation('Download BAS')]
    #[Tag('Calculators')]
    #[Request(BasCalculatorRequest::class)]
    #[Response(
        description: 'A download response containing the PDF.',
        type: 'application/pdf'
    )]
    public function __invoke(
        BasCalculatorRequest $request,
        BasCalculator $basCalculator,
        Documents $documents,
    ) {
        return $documents
            ->generatePdf(new BusinessActivityStatement(
                name: $request->name ?: '',
                description: $request->description ?: '',
                calculations: $basCalculator(BasCalculatorInput::fromRequest($request))
            ))
            ->download();
    }
}
