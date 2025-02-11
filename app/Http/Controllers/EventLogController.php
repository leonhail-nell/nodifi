<?php

namespace App\Http\Controllers;

use App\Events\EquifaxEnabled;
use App\Events\SimpleKycRequestSent;
use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\Bid;
use App\Models\Application\Calculation;
use App\Models\Application\Event;
use App\Models\Application\EventLog;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Models\Application\LenderSubmission;
use App\Models\Flex\FlowStatus;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Laravel\Passport\Passport;

class EventLogController extends Controller
{
    private $eventName;

    public function create($event, $eventName, $data = [])
    {
        $this->eventName = $eventName;

        switch ($eventName) {
            case Group::EVENTS['created']:
            case Group::EVENTS['updated']:
            case Group::EVENTS['deleted']:

                $this->store(['group' => $event->record]);

                break;

            case Application::EVENTS['created']:
            case Application::EVENTS['invite']:
            case Application::EVENTS['clone']:
            case Application::EVENTS['template']:
            case Application::EVENTS['convert']:
            case Application::EVENTS['adopted']:
            case Calculation::createdEvent():
            case Bid::generatedPdfEvent():
            case AssisterSubmission::EVENTS['submitted']:
            case LenderSubmission::EVENTS['submitted']:
                $this->store(['application' => $event->application]);

                break;

            case Application::EVENTS['submitted']:

                $this->store(['application' => $event->application, 'flow' => $event->flow, 'user' => $event->user, 'client' => $event->client, 'ip' => $event->ip]);

                break;

            case FlowStatus::createdEvent():
            case FlowStatus::completedEvent():

                $flowStatus = $event->flowStatus;
                $application = $flowStatus->application;
                $flow = $flowStatus->flow;

                $this->store(['application' => $application, 'flow' => $flow]);

                break;

            case Lead::EVENTS['expand']:

                $lead = $event->lead;
                $application = $lead->application;

                $this->store(['application' => $application]);

                break;

            case Lead::EVENTS['created']:

                $lead = $event->lead;
                $application = $lead->application;

                $this->store(['application' => $application, 'user' => $event->user, 'ip' => $event->ip]);

                break;

            case User::loggedInEvent():

                $this->store(['user' => $event, 'client' => $data['client']]);

                break;

            case User::registeredEvent():
                $this->store(['user' => $event->user]);

                break;

            case SimpleKycRequestSent::NAME:
                $this->store([
                    'user' => Auth::user(),
                    'application' => $event->application,
                    'meta' => [
                        'request' => $event->parameters,
                        'skycApplicationId' => $event->skycApplicationId,
                        'success' => $event->success,
                    ],
                ]);

                break;

            case EquifaxEnabled::NAME:
                $this->store([
                    'user' => $event->user,
                    'group' => $event->group,
                ]);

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
        $flow = $data['flow'] ?? null;
        $user = $data['user'] ?? null;
        $group = $data['group'] ?? null;

        $ip = $data['ip'] ?? null;

        $events = Event::where('name', $this->eventName)->first();

        $eventLogs = new EventLog();

        // group
        if (! empty($group)) {
            $eventLogs->group()->associate($group);
        } else {
            if (! empty($application)) {
                // applications always have a group, add it to the log.
                $group = $application->group()->first();
                $eventLogs->group()->associate($group);
            }
        }

        // application
        if (! empty($application)) {
            $eventLogs->application()->associate($application);
        }

        // user
        $eventLogs->user_id = $user ? $user->id : (Auth::user()->id ?? null);

        // events
        $eventLogs->event()->associate($events);

        // ip address
        $eventLogs->ip = (! empty($ip)) ? $ip : Request::ip();

        // flow_id
        if (! empty($flow)) {
            $flow->eventLogs()->save($eventLogs);
        }

        // client
        $client = $data['client'] ?? getMiddlewareData('AuthToken', 'auth.client');

        $client = Passport::client()->find($client);
        $eventLogs->client()->associate($client);

        // token
        $eventLogs->token_name = config('auth.token.name');

        // meta
        if (isset($data['meta']) && is_array($data['meta'])) {
            $eventLogs->meta = $data['meta'];
        }

        $eventLogs->save();
    }
}
