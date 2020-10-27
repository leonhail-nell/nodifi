<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Http\Helpers\DataHelpers;
use Illuminate\Support\Facades\Session;


class UserLoggedIn
{
    const USER_LOGGEDIN = 'user.loggedIn';

    /**
     * Handle the event.
     * Reference : https://laravel.com/docs/6.x/passport#events
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $eventLogData =    [
            'event'      => self::USER_LOGGEDIN,
            'user_id'    => $event->userId
        ];
        $saved = DataHelpers::eventLog($eventLogData);
        if($saved){
            Session::flash('flash-status', 'Success');
        }
        \Log::info('LISTEN User LoggedIn '. $event->userId);
    }
}
