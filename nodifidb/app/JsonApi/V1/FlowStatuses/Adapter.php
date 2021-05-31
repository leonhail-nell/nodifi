<?php

namespace App\JsonApi\V1\FlowStatuses;

use App\Events\FlowStatus\Created;
use App\Events\FlowStatus\Completed;
use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\BaseAdapter;
use App\Models\Flex\FlowStatus;
use App\Models\Application\Event;
use App\Models\Application\Eventlog;
use CloudCreativity\LaravelJsonApi\Document\ResourceObject;


class Adapter extends BaseAdapter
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

    protected function created(FlowStatus $flowStatus)
    {
        if (is_null($flowStatus->highest_step)) {
            $flowStatus->highest_step = $flowStatus->current_step;
            $flowStatus->save();
        }

        if ($flowStatus->completed == 1) {
            event(new Completed($flowStatus, $flowStatus->completedEvent()));
        }else{
            event(new Created($flowStatus, $flowStatus->createdEvent()));
        }

    }

    protected function updated(FlowStatus $flowStatus)
    {
        if ($flowStatus->current_step > $flowStatus->highest_step) {
            $flowStatus->highest_step = $flowStatus->current_step;
            $flowStatus->save();
        }

        if ($flowStatus->completed == 1) {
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
