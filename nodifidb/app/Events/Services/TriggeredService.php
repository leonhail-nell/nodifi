<?php

namespace App\Events\Services;

use Illuminate\Support\Facades\Auth;

class TriggeredService
{
    public $user;
    public $eventName;
    public $application;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($serviceEventName, $application = null)
    {
        $this->user = Auth::user();
        $this->eventName = $serviceEventName;
        $this->application = $application;
    }
}
