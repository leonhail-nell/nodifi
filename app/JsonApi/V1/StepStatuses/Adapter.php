<?php

namespace App\JsonApi\V1\StepStatuses;

use App\Events\StepStatus\Updated;
use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'step-statuses';

    protected $hasAppThrough = 'flowStatus';

    protected function flowStatus()
    {
        return $this->belongsTo();
    }

    protected function step()
    {
        return $this->belongsTo();
    }

    protected function updated($stepStatus)
    {
        event(new Updated($stepStatus));
    }

    // ! see note on model

    // protected function flow() {
    //     return $this->belongsTo();
    // }

    // protected function application() {
    //     return $this->belongsTo();
    // }
}
