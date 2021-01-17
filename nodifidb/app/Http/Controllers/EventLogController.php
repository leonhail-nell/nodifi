<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application\EventLog;
use App\Models\Application\Event;

class EventLogController extends Controller
{
    /**
     * Show the profile for the given user.
     *
     * @param  int  $id
     * @return View
     */
    public function create($flowStatus)
    {

        $application = $flowStatus->application;
        $user = $application->creator;

        $eventLogs = new EventLog;

        //user_id
        $eventLogs->users()->associate($user);

        //application_id
        $eventLogs->applications()->associate($application);

        if ($flowStatus->submitted == null || $flowStatus->submitted == 0) {
            $event = $flowStatus->createdEvent();
        } else {
            $event = $flowStatus->updatedEvent();
        }

        $events = Event::where('name', $event)->first();
        $eventLogs->event()->associate($events);

        //ip
        $eventLogs->ip = \Request::ip();

        //flow_id
        $flow = $flowStatus->flow;
        $flow->eventlogs()->save($eventLogs);
    }
}
