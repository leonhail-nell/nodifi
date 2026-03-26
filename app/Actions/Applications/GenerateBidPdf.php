<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Events\Bid\GeneratedPdf;
use App\Http\Controllers\BidPDFController;
use App\Models\Application\Application;

final readonly class GenerateBidPdf
{
    public function __invoke(Application $application): void
    {
        BidPDFController::generatePDF($application);

        $bid = $application->bid()->firstOrFail();

        GeneratedPdf::dispatch($bid, $application, $bid->generatedPdfEvent());
    }
}
