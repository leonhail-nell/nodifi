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
        $eventLog = new EventLog($eventLogData);
        $eventLog->user_id = 1;//(isset($eventLogData['user_id'])) ? $eventLogData['user_id'] : \Auth::User()->id;
        $eventLog->ip = \Request::ip();
        $saved = $eventLog->save();
        return $saved;
    }
}
