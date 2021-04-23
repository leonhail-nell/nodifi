<?php

namespace App\Http\Controllers;

use App\Http\Controllers\JsonApiController;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\Nodifi\Services\QuoteService;

class ApplicationsController extends JsonApiController
{
    protected function updated($application, $request) {

        parent::updated($application, $request);

        Service::runMany([
            new CalculateService([
                'resource' => 'applications',
                'record'   => $application,
            ]),
            new QuoteService([
                'resource' => 'applications',
                'record'   => $application,
            ]),
        ]);
    }
}
