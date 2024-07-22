<?php

declare(strict_types=1);

namespace App\Calculators\BusinessActivityStatements\Controllers;

use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Calculators\BusinessActivityStatements\Requests\BasCalculatorRequest;
use App\Documents\BusinessActivityStatement;
use App\Documents\Documents;
use App\Enums\ApiGroup;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;

class DownloadBasController
{
    #[Operation('Download BAS')]
    #[Tag(ApiGroup::Tools->value)]
    #[Request(BasCalculatorRequest::class)]
    #[Response(
        description: 'A download response containing the PDF.',
        type: 'application/pdf'
    )]
    public function __invoke(
        BasCalculatorRequest $request,
        Documents $documents,
    ) {
        return $documents
            ->generatePdf(new BusinessActivityStatement(
                input: BasCalculatorInput::fromRequest($request),
                logoPath: $request->user()?->defaultGroup?->logoPath(),
            ))
            ->download();
    }
}
