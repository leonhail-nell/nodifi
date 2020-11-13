<?php

namespace App\JsonApi\V1\FlowStatuses;

use App\Events\Application\Submitted;
use App\JsonApi\V1\BaseAdapter;
use App\Models\Flex\FlowStatus;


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

    protected function updated(FlowStatus $flowstatus)
    {
        $application = $flowstatus->application->first();
        $last_step = $application->getlastFlowStep();

        if($flowstatus->current_step == $last_step) {
            event(new Submitted($application));
        }
    }
}
