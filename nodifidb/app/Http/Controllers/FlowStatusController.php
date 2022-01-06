<?php

namespace App\Http\Controllers;

use App\Nodifi\Services\EvaluateStepStatesService;

class FlowStatusController extends JsonApiController
{
    protected function updating($flowStatus, $request)
    {
        parent::updated($flowStatus, $request);

        (new EvaluateStepStatesService($flowStatus))->run();
    }
}
