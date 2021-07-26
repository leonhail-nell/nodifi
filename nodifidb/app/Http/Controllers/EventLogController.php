<?php

namespace App\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\EventLog;
use App\Models\Application\Event;
use App\Models\Flex\FlowStatus;
use App\Models\Application\Lead;
use App\User;

use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Passport;

class EventLogController extends Controller
{
    private $eventName;

    public function create($class, $eventName, $data = [])
    {
        $this->eventName = $eventName;

        switch ($eventName) {

            case FlowStatus::createdEvent():
            case FlowStatus::completedEvent():

                $flowStatus = $class->flowStatus;
                $application = $flowStatus->application;
                $flow = $flowStatus->flow;

                $this->store([ 'application' => $application, 'flow' => $flow ]);

                break;

            case Lead::createdEvent():

                $lead = $class->lead;
                $application = $lead->application;

                $this->store([ 'application' => $application ]);

                break;

            case User::loggedInEvent():

                $this->store([ 'user' => $class, 'client' => $data['client'] ]);

                break;
            case Application::createdEvent():
                $this->store($eventName, $class->application);
                break;
            default:

                $this->store();

                break;
        }

    }

    public function store($data = [])
    {
/*
        \Log::info('LISTEN store event_log',
        ['event: ' . $eventName,
        'application ' . $application,
        'flow '. $flow,
        'user '. $user
        ]);
*/
        $application = $data['application'] ?? null;
        $flow        = $data['flow'] ?? null;
        $user        = $data['user'] ?? null;

        $events = Event::where('name', $this->eventName)->first();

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

        // client
        if ($client = $data['client'] ?? getMiddlewareData('AuthToken', 'auth.client')) {

            $client = Passport::client()->find($client);
            $eventLogs->client()->associate($client);
        }

        $eventLogs->save();

    }

}
