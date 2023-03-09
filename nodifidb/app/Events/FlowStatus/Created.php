<?php

namespace App\Events\FlowStatus;

class Created
{
    public $eventName;

    public $flowStatus;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($flowStatus, $eventName)
    {
        $this->flowStatus = $flowStatus;
        $this->eventName = $eventName;
    }
}
