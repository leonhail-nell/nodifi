<?php

namespace App\JsonApi\V1\StepStatuses;

use App\JsonApi\V1\BaseAdapter;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'step-statuses';

    protected function flowStatus() {
        return $this->belongsTo();
    }

    protected function step() {
        return $this->belongsTo();
    }

    // ! see note on model

    // protected function flow() {
    //     return $this->belongsTo();
    // }

    // protected function application() {
    //     return $this->belongsTo();
    // }
}
