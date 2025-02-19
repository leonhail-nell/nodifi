<?php

declare(strict_types=1);

namespace App\ApplicationForms\AssetsAndLiabilities\Http\Controllers;

use App\Calculators\StatementsOfPosition\Data\Input;
use App\Documents\Documents;
use App\Documents\StatementOfPosition;
use App\Models\Application\Application;
use App\Models\Application\Business;
use Illuminate\Support\Facades\Auth;

class DownloadBusinessStatementOfPositionController
{
    public function __invoke(
        Application $application,
        Business $business,
        Documents $documents,
    ) {
        return $documents
            ->generatePdf(new StatementOfPosition(
                name: $business->name ?: 'Business',
                input: Input::fromBusiness($business),
                logoPath: Auth::user()?->defaultGroup?->logoPath(),
            ))
            ->download();
    }
}
