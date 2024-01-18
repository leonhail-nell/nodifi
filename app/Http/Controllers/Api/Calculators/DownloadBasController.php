<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Calculators;

use App\Calculators\BasCalculator;
use App\Calculators\Data\Bas\BasCalculatorInput;
use App\Calculators\Requests\BasCalculatorRequest;
use App\Documents\BusinessActivityStatement;
use App\Documents\Documents;

class DownloadBasController
{
    public function __invoke(
        BasCalculatorRequest $request,
        BasCalculator $basCalculator,
        Documents $documents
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
