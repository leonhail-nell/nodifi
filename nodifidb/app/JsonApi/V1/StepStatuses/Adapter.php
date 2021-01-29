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

    protected function creating($stepStatus, $resource)
    {
        $flowStatus = $stepStatus->flowStatus;

        if (is_null($flowStatus)) {
            abort(400, "Cannot create resource without a flow.");
        }

        $application = $flowStatus->application;

        // * if the flow-status doesn't have an application, the step-status can freely be related to it.
        if (is_null($application)) return;

        $this->checkApplicationRelationship($flowStatus, 'create', 'flow-status');
    }

    // ! see note on model

    // protected function flow() {
    //     return $this->belongsTo();
    // }

    // protected function application() {
    //     return $this->belongsTo();
    // }
}
