<?php

namespace App\Http\Controllers;

use App\Http\Controllers\JsonApiController;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\Nodifi\Services\GenerateBidPdfService;
use App\Nodifi\Services\QuoteService;
use App\Nodifi\Services\MappingService;

class ApplicationsController extends JsonApiController
{
    protected function updating($application, $request) {

        parent::updating($application, $request);

        (new GenerateBidPdfService($application))->run();
    }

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
            new MappingService([
                'resource' => 'applications',
                'record'   => $application,
            ]),
        ]);
    }
}
