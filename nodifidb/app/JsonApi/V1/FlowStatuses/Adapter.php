<?php

namespace App\JsonApi\V1\FlowStatuses;

use App\Events\FlowStatus\Completed;
use App\Events\FlowStatus\Created;
use App\JsonApi\V1\FamAdapter;
use Illuminate\Http\Request;

class Adapter extends FamAdapter
{
    protected $resourceType = 'flow-statuses';
    protected $creatingWithApplication;
    protected $updatingWithApplication;

    protected function application()
    {
        return $this->belongsTo();
    }

    protected function flow()
    {
        return $this->belongsTo();
    }

    protected function stepStatuses()
    {
        return $this->hasMany();
    }

    protected function entity()
    {
        return $this->belongsTo();
    }

    protected function created($flowStatus)
    {
        if (is_null($flowStatus->highest_step)) {
            $flowStatus->highest_step = $flowStatus->current_step;
            $flowStatus->save();
        }

        if ($flowStatus->completed == 1) {
            parent::created($flowStatus); // trigger FamUpdated
            $data = [
                'eventName' => $flowStatus->completedEvent(),
                'ip'        => request()->server('REMOTE_ADDR'),
            ];
            event(new Completed($flowStatus, $data));
        } else {
            event(new Created($flowStatus, $flowStatus->createdEvent()));
        }
    }

    protected function updated($flowStatus)
    {
        if ($flowStatus->current_step > $flowStatus->highest_step) {
            $flowStatus->highest_step = $flowStatus->current_step;
            $flowStatus->save();
        }

        if (request()->has('source')) {
            $source = request()->query('source');
            $flow = $flowStatus->flow;

            if (in_array($source, $flow::SOURCE_NAMES)) {
                $flow->source_name = $source;
            } else {
                abort(400, "Source '$source' name not found. It m not yet set in the Flow model");
            }
        }

        if ($flowStatus->completed == 1) {
            parent::updated($flowStatus); // trigger FamUpdated
            $data = [
                'eventName' => $flowStatus->completedEvent(),
                'ip'        => request()->server('REMOTE_ADDR'),
            ];
            event(new Completed($flowStatus, $data));
        }
        //JOY: commenting this as old logic in getting the last step of the flow to trigger the event
        /*$application = $flowstatus->application;
        $last_step = $application->getlastFlowStep();

        if($flowstatus->current_step == $last_step) {
            event(new Submitted($application));
        }*/
    }
}
