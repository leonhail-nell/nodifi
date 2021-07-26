<?php

namespace App\Listeners;

use App\Http\Controllers\EventLogController;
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
        $eventLog = new EventLogController();

        $user = !isset($event->userId) ? 0 : User::find($event->userId); // if no user_id (guest), set it to 0
        $client = $event->clientId;

        $eventLog->create($user, User::loggedInEvent(), [ 'client' => $client ]);
    }
}
