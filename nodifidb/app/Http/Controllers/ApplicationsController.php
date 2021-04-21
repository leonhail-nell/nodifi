<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\Proxies\Nodifi\QuoteController;
use App\Http\Controllers\JsonApiController;
use App\Nodifi\Services\CalculateService;

class ApplicationsController extends JsonApiController
{
    // runs this before the record is created
    protected function reading($application, $request)
    {
        $runQuote = array_key_exists('run-quote', $request->query());

        if ($runQuote) {
            $quoteController = new QuoteController();
            $quoteController->runFullApp($application);
        }

        parent::reading($application, $request);
    }

    protected function updated($application, $request) {

        parent::updated($application, $request);

        $calculateService = new CalculateService([
            'resource' => 'applications',
            'record'   => $application,
        ]);

        $calculateService->run();
    }
}
