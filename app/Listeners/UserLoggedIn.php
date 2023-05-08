<?php

namespace App\Listeners;

use App\Http\Controllers\EventLogController;
use App\User;

class UserLoggedIn
{
    // const USER_LOGGEDIN = 'user.loggedIn';

    /**
     * Handle the event.
     * Reference : https://laravel.com/docs/6.x/passport#events.
     */
    public function handle(object $event): void
    {
        $eventLog = new EventLogController();

        $user = ! isset($event->userId) ? 0 : User::find($event->userId); // if no user_id (guest), set it to 0
        $client = $event->clientId;

        $eventLog->create($user, User::loggedInEvent(), ['client' => $client]);
    }
}
