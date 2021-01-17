<?php

namespace App\Listeners;

use App\Http\Controllers\EventLogController;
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
        $eventlog = new EventLogController();
        $user = User::find($event->userId)->first();
        $eventlog->create($user, $user->loggedInEvent());
    }
}
