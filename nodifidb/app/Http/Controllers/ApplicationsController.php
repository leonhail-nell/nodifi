<?php

namespace App\Http\Controllers;

use App\Http\Controllers\JsonApiController;
use App\Nodifi\Service;
use App\Nodifi\Services\CalculateService;
use App\Nodifi\Services\GreetingService;
use App\Nodifi\Services\QuoteService;

class ApplicationsController extends JsonApiController
{
    protected function created($application, $request) {

        $greetingService = new GreetingService('ApplicationsController->created says: Hello');
        $greetingService->run();
    }

    protected function updated($application, $request) {

        parent::updated($application, $request);

        Service::runMany([
            new GreetingService('ApplicationsController->updated says: Hello'),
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
