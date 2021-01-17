<?php

namespace App\Traits;

use App\Models\Application\Event;
use App\Models\Application\EventLog;

trait EventLogs
{

    public function storeFlowsEventLog($flowStatus, $eventName)
    {
        $events = Event::where('name', $eventName)->first();
        $application = $flowStatus->application;
        $user = $application->creator;
        $flow = $flowStatus->flow;

        //check for duplicate record
        $eventLogs = EventLog::where('application_id', $application->id)
        ->where('flow_id', $flow->id)
        ->first();

        if (empty($eventLogs)) {
            $eventLogs = new EventLog;
        }

        //user_id
        $eventLogs->users()->associate($user);

        //application_id
        $eventLogs->applications()->associate($application);
        $eventLogs->event()->associate($events);

        //ip
        $eventLogs->ip = \Request::ip();

        //flow_id
        $flow->eventlogs()->save($eventLogs);
    }

    public function storeUsersEventLog($user, $eventName)
    {
        $events = Event::where('name', $eventName)->first();

        $eventLogs = new EventLog;
        $eventLogs->users()->associate($user);
        $eventLogs->event()->associate($events);
        $eventLogs->ip = \Request::ip();
        $eventLogs->save();

    }

}
