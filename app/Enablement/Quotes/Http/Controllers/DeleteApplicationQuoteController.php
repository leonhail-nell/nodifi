<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\ApplicationQuote;

final readonly class DeleteApplicationQuoteController
{
    public function __invoke(
        Application $application,
        ApplicationQuote $applicationQuote,
    ) {
        $applicationQuote->lenderComparison?->quote()->delete();
        $applicationQuote->lenderComparison()->delete();

        $applicationQuote->loanCalculator()->delete();

        $applicationQuote->delete();

        return response()->noContent();
    }
}
