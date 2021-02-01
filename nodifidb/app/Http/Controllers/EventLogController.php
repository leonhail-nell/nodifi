<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Application\EventLog;
use App\Traits\EventLogs;
class EventLogController extends Controller
{

    use EventLogs;
    /**
     * Show the profile for the given user.
     *
     * @param  int  $id
     * @return View
     */
    public function create($class, $eventName)
    {
        switch ($eventName) {
            case 'users.loggedIn' : //users.loggedIn
                $this->storeUsersEventLog($class, $eventName);
                break;
            case 'flows.started' : //flows.started
                $this->storeFlowsEventLog($class->flowStatus, $eventName);
                break;
            case 'flows.submitted' : //flows.submitted
                $this->storeFlowsEventLog($class->flowStatus, $eventName);
                break;
          
            default:
                $this->storeUsersEventLog($class, $eventName);
                break;
        }
        
    }

}
