<?php

namespace App\JsonApi\V1\StepStatuses;

use App\Events\StepStatus\Updated;
use App\JsonApi\V1\FamAdapter;


class Adapter extends FamAdapter
{
    protected $resourceType = 'step-statuses';
    protected $hasAppThrough = 'flowStatus';

    protected function flowStatus() {
        return $this->belongsTo();
    }

    protected function step() {
        return $this->belongsTo();
    }

    protected function creating($stepStatus, $resource) {
        $this->checkApplicationRelationship($stepStatus, 'create');
    }

    protected function updating($stepStatus, $resource) {
        $this->checkApplicationRelationship($stepStatus, 'update');
    }

    protected function updated($stepStatus, $resource) {
        event(new Updated($stepStatus));
    }

    protected function checkApplicationRelationship($record, $action, $relationship = 'flow-status')
    {
        $flowStatus = $record->flowStatus;

        if (is_null($flowStatus)) {
            abort(400, "Cannot $action resource without a $relationship.");
        }

        $application = $flowStatus->application;

        // * if the flow-status doesn't have an application, the step-status can freely be related to it.
        if (is_null($application)) return;

        parent::checkApplicationRelationship($flowStatus, $action, $relationship);
    }


    // ! see note on model

    // protected function flow() {
    //     return $this->belongsTo();
    // }

    // protected function application() {
    //     return $this->belongsTo();
    // }
}
