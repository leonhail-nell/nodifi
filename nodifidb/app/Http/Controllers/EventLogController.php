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
        $isSave = $eventLog->save();

        return $isSave;
    }
}
