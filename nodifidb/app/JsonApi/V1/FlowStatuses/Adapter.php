<?php

namespace App\JsonApi\V1\FlowStatuses;

use App\Events\FlowStatus\Created;
use App\Events\FlowStatus\Updated;
use App\JsonApi\V1\BaseAdapter;
use App\Models\Flex\FlowStatus;
use App\Models\Application\Event;
use App\Models\Application\Eventlog;

class Adapter extends BaseAdapter
{
    protected $resourceType = 'flow-statuses';

    protected function application() {
        return $this->belongsTo();
    }

    protected function flow() {
        return $this->belongsTo();
    }

    protected function stepStatuses() {
        return $this->hasMany();
    }

    protected function created(FlowStatus $flowstatus)
    {

        event(new Created($flowstatus));

    }

    protected function updated(FlowStatus $flowstatus)
    {
        event(new Updated($flowstatus));
        
        //commenting this as old logic in getting the last step of the flow to trigger event
        /*$application = $flowstatus->application->first();
        $last_step = $application->getlastFlowStep();

        if($flowstatus->current_step == $last_step) {
            event(new Submitted($application));
        }*/
    }
}
