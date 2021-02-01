<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Http\Helpers\EventHelpers;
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
        $eventName = User::loggedInEvent();
        $eventLog = [
            'event' => $eventName,
            'user_id' => !isset($event->userId) ? 0 : $event->userId // if no user_id (guest), set it to 0
        ];
        EventHelpers::eventLog($eventLog);
    }
}
