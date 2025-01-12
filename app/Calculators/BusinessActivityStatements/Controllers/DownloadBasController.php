<?php

declare(strict_types=1);

namespace App\Calculators\BusinessActivityStatements\Controllers;

use App\Calculators\BusinessActivityStatements\Data\BasCalculatorInput;
use App\Calculators\BusinessActivityStatements\Requests\BasCalculatorRequest;
use App\Documents\BusinessActivityStatement;
use App\Documents\Documents;

class DownloadBasController
{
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
