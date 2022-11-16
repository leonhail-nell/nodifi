<?php

namespace App\Events\FlowStatus;

use Illuminate\Support\Facades\Auth;

class Completed
{
    public $flowStatus;

    public $authUser;

    public $eventName;

    public $ip;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($flowStatus, $data)
    {
        $this->flowStatus = $flowStatus;
        $this->authUser = Auth::user();
        $this->eventName = $data['eventName'];
        $this->ip = $data['ip'];
    }
}
