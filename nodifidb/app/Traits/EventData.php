<?php

namespace App\Traits;

use App\Http\Controllers\EventLogController;

class EventData
{

    public static function eventLog($data)
    {
        $elc = new EventLogController();
        $saved = $elc->create($data);

        return $saved;
    }

    public static function getEventData($event)
    {
        $class = get_class($event);

        switch ($class) {
            case 'App\Events\Application\Created':
                return ['event' => $event->application->createdEvent()];
                break;
            case 'App\Events\Application\Updated':
                return ['event' => $event->application->updatedEvent()];
                break;
            case 'App\Events\Application\Invited':
                return ['event' => $event->application::invitedEvent()];
                break;
            case 'App\Events\User\Registered':
                return ['event' => $event->user->registeredEvent(), 'user_id' => $event->user->id];
                break;
            case 'App\Events\User\ForgotPassword':
                return ['event' => $event->user->forgotPasswordEvent(), 'user_id' => $event->user->id];
                break;
            default:
                # code...
                break;
        }
    }

}

?>