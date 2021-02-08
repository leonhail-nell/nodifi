<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\EventLog;

class EventLogController extends Controller
{
    /**
     * Show the profile for the given user.
     *
     * @param  int  $id
     * @return View
     */
    public function create($eventLogData)
    {
        $authUser = \Auth::user() ? \Auth::user()->id : null;

        $eventLog = new EventLog($eventLogData);
        $eventLog->user_id = (isset($eventLogData['user_id'])) ? $eventLogData['user_id'] : $authUser;
        $eventLog->ip = \Request::ip();
        $eventLog->save();
    }
}
