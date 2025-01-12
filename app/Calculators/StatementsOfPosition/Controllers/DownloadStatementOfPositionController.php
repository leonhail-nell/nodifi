<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Controllers;

use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\StatementsOfPosition\Requests\StatementOfPositionRequest;
use App\Documents\Documents;
use App\Documents\StatementOfPosition;
use Illuminate\Support\Facades\Auth;

class DownloadStatementOfPositionController
{
    public function __invoke(
        StatementOfPositionRequest $request,
        Documents $documents,
    ) {
        return $documents
            ->generatePdf(new StatementOfPosition(
                name: $request->name ?: '',
                input: Input::from($request),
                logoPath: Auth::user()?->defaultGroup?->logoPath(),
            ))
            ->download();
    }
}
