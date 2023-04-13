<?php

namespace App\Events\Application;

class Created
{
    public $application;

    public $eventName;

    public $data;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($application, $data = null)
    {
        $this->application = $application;
        $this->eventName = $application::EVENTS['created'];
        $this->data = $data;
    }
}
