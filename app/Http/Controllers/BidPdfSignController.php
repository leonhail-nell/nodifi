<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Documents\Jobs\SendBidDocumentToSign;
use App\Models\Application\Application;

class BidPdfSignController extends Controller
{
    public function __invoke(Application $application)
    {
        SendBidDocumentToSign::dispatch($application);
    }
}
