<?php

namespace App\Http\Controllers;

use App\Nodifi\Service;
use App\Nodifi\Services\GenerateBidPdfService;
use App\Nodifi\Services\LenderSubmitService;
use App\Nodifi\Services\MappingService;
use App\Nodifi\Services\QuoteService;
use App\Nodifi\Services\InitStatusesService;

class ApplicationsController extends JsonApiController
{
    protected function updating($application, $request)
    {
        parent::updating($application, $request);

        Service::runMany([
            new InitStatusesService([
                'application' => $application,
                'request'     => $request->all()
            ]),
            new GenerateBidPdfService($application),
        ]);
    }

    protected function updated($application, $request)
    {
        parent::updated($application, $request);

        Service::runMany([
            new QuoteService([
                'resource' => 'applications',
                'record'   => $application,
            ]),
            new MappingService([
                'resource' => 'applications',
                'record'   => $application,
            ]),
            new LenderSubmitService([
                'resource' => 'applications',
                'record'   => $application,
            ]),
        ]);
    }
}
