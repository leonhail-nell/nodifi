<?php

namespace App\Events\FlowStatus;

use Illuminate\Support\Facades\Auth;

class Completed
{

    public $flowStatus;
    public $authUser;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($flowStatus, $eventName, $ip)
    {
        $this->flowStatus = $flowStatus;
        $this->authUser = Auth::user();
        $this->eventName = $eventName;
        $this->ip = $ip;
    }
}
