<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Controllers;

use App\Ai\Actions\ExtractFromFinancialDocument;
use App\Calculators\FinancialScorecards\Data\Responses\ImportFinancialScorecardResponseData;
use App\Calculators\FinancialScorecards\Requests\ImportFinancialScorecardRequest;
use App\Models\Application\Application;

class ImportFinancialScorecardController
{
    public function __invoke(
        ImportFinancialScorecardRequest $request,
        Application $application,
        ExtractFromFinancialDocument $extractFromFinancialDocument,
    ) {
        return ImportFinancialScorecardResponseData::fromFinancialDocumentReaderResponseData(
            $extractFromFinancialDocument->__invoke($request->file('file'))
        );
    }
}
