<?php

namespace App\Events\Application;

class Submitted
{
    public $application, $eventName, $data;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($application, $data = null)
    {
        $this->application = $application;
        $this->eventName   = $application::EVENTS['submitted'];
        $this->data        = $data;
    }
}
