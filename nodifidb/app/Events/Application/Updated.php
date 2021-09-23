<?php

namespace App\Events\Application;

class Updated
{
    public $application, $eventName, $data;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($application, $eventName, $data = null)
    {
        $this->application = $application;
        $this->eventName   = $eventName;
        $this->data        = $data;
    }
}
