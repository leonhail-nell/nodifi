<?php

namespace App\Nodifi\Services;

use App\Events\Bid\GeneratedPdf;
use App\Http\Controllers\BidPDFController;
use App\Nodifi\Service;

class GenerateBidPdfService extends Service
{
    protected $name = 'bid';

    protected function runService()
    {
        $application = $this->data();

        BidPDFController::generatePDF($application);

        $bid = $application->bid()->first();

        event(new GeneratedPdf($bid, $application, $bid->generatedPdfEvent()));
    }
}
