<?php

namespace App\Http\Controllers;

use App\Models\Application\Application;
use Illuminate\Http\Request;
use App\Models\Application\EventLog;
use App\Models\Application\Event;
use App\Models\Flex\FlowStatus;
use App\Models\Application\Lead;
use App\Models\Application\Bid;
use App\User;

use Illuminate\Support\Facades\Auth;

class EventLogController extends Controller
{
    /**
     * Show the profile for the given user.
     * $class is the $event object
     * @return View
     */
    public function create($event, $eventName)
    {
        switch ($eventName) {

            case Application::createdEvent():
            case Application::inviteEvent():
            case Bid::generatedPdfEvent():

                $this->store($eventName, $event->application);
                break;

            case FlowStatus::createdEvent():
            case FlowStatus::completedEvent():

                $flowStatus = $event->flowStatus;
                $application = $flowStatus->application;
                $flow = $flowStatus->flow;

                $this->store($eventName, $application, $flow);
                break;

            case Lead::createdEvent():

                $lead = $event->lead;
                $application = $lead->application;

                $this->store($eventName, $application);
                break;

            case User::loggedInEvent():

                $this->store($eventName, null, null, $event);
                break;

            default:

                $this->store($eventName);
                break;
        }

    }

    public function store($eventName, $application = null, $flow = null, $user = null)
    {
/*
        \Log::info('LISTEN store event_log',
        ['event: ' . $eventName,
        'application ' . $application,
        'flow '. $flow,
        'user '. $user
        ]);
*/

        $events = Event::where('name', $eventName)->first();

        $eventLogs = new EventLog;

        //application
        if (!empty($application)) {

            $eventLogs->applications()->associate($application);
        }

        //user

        if (!empty($user)) {

            $eventLogs->user_id = $user->id;

        }else{

            $eventLogs->user_id = (!empty(Auth::user())) ? Auth::user()->id : null;
        }

        //events
        $eventLogs->event()->associate($events);

        //ip address
        $eventLogs->ip = \Request::server('REMOTE_ADDR');

        //flow_id
        if (!empty($flow)) {
            $flow->eventLogs()->save($eventLogs);
        }

        $eventLogs->save();

    }

}
