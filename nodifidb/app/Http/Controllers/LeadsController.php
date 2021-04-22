<?php

namespace App\Http\Controllers;

use App\Http\Controllers\JsonApiController;
use App\Nodifi\Services\LeadExpandService;

class LeadsController extends JsonApiController
{
    protected function updated($leads, $request) {

        parent::updated($leads, $request);

        $leadExpandService = new LeadExpandService([
            'resource' => 'leads',
            'record'   => $leads,
        ]);

        $leadExpandService->run();
    }
}
