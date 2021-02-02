<?php

namespace App\JsonApi\V1\FlowStatuses;

use App\Events\FlowStatus\Created;
use App\Events\FlowStatus\Submitted;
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
        if ($flowStatus->submitted == 1) {
            event(new Submitted($flowStatus, $flowStatus->submittedEvent()));
        }else{
            event(new Created($flowStatus, $flowStatus->createdEvent()));
        } 
        
    }

    protected function updated(FlowStatus $flowStatus)
    {
        if ($flowStatus->submitted == 1) {
            event(new Submitted($flowStatus, $flowStatus->submittedEvent()));
        } else {
            event(new Created($flowStatus, $flowStatus->createdEvent()));
        } 
        //JOY: commenting this as old logic in getting the last step of the flow to trigger the event
        /*$application = $flowstatus->application;
        $last_step = $application->getlastFlowStep();

        if($flowstatus->current_step == $last_step) {
            event(new Submitted($application));
        }*/
    }
}
