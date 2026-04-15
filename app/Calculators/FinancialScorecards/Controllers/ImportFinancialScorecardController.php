<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Controllers;

use App\Ai\Actions\ExtractFromFinancialDocument;
use App\Calculators\FinancialScorecards\Data\Responses\ImportFinancialScorecardResponseData;
use App\Calculators\FinancialScorecards\Requests\ImportFinancialScorecardRequest;
use App\Models\Application\Application;
use Illuminate\Validation\ValidationException;

class ImportFinancialScorecardController
{
    public function __invoke(
        ImportFinancialScorecardRequest $request,
        Application $application,
        ExtractFromFinancialDocument $extractFromFinancialDocument,
    ) {
        $result = $extractFromFinancialDocument->__invoke($request->file('file'));

        throw_if(
            condition: $result->years->isEmpty(),
            exception: ValidationException::withMessages([
                'file' => 'No data could be extracted from the financial document.',
            ])
        );

        return ImportFinancialScorecardResponseData::fromFinancialDocumentReaderResponseData($result);
    }
}
