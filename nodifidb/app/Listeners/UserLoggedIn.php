<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Traits\EventData;
use Illuminate\Support\Facades\Session;
use App\User;


class UserLoggedIn
{
    // const USER_LOGGEDIN = 'user.loggedIn';

    /**
     * Handle the event.
     * Reference : https://laravel.com/docs/6.x/passport#events
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $user = new User;
        $eventName = $user->loggedInEvent();
        $eventLog = [
            'event' => $eventName, 
            'user_id' => $event->userId
        ];
        EventData::eventLog($eventLog);
    }
}
