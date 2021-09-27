<?php

namespace App\JsonApi\V1\FlowStatuses;

use App\Events\Application\Submitted as AppSubmitted;
use App\Events\FlowStatus\Created;
use App\Events\FlowStatus\Completed;
use App\JsonApi\V1\FamAdapter;

class Adapter extends FamAdapter
{
    protected $resourceType = 'flow-statuses';
    protected $creatingWithApplication;
    protected $updatingWithApplication;

    protected function application() {
        return $this->belongsTo();
    }

    protected function flow() {
        return $this->belongsTo();
    }

    protected function stepStatuses() {
        return $this->hasMany();
    }

    protected function created($flowStatus)
    {
        if (is_null($flowStatus->highest_step)) {
            $flowStatus->highest_step = $flowStatus->current_step;
            $flowStatus->save();
        }

        if ($flowStatus->completed == 1) {
            parent::created($flowStatus); // trigger FamUpdated
            event(new Completed($flowStatus, $flowStatus->completedEvent()));
        }else{
            event(new Created($flowStatus, $flowStatus->createdEvent()));
        }

    }

    protected function updated($flowStatus)
    {
        if ($flowStatus->current_step > $flowStatus->highest_step) {
            $flowStatus->highest_step = $flowStatus->current_step;
            $flowStatus->save();
        }

        if ($flowStatus->completed == 1) {
            parent::updated($flowStatus); // trigger FamUpdated
            event(new AppSubmitted($flowStatus->application));
            event(new Completed($flowStatus, $flowStatus->completedEvent()));
        }
        //JOY: commenting this as old logic in getting the last step of the flow to trigger the event
        /*$application = $flowstatus->application;
        $last_step = $application->getlastFlowStep();

        if($flowstatus->current_step == $last_step) {
            event(new Submitted($application));
        }*/
    }
}
