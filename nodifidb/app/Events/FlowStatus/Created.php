<?php

namespace App\Events\FlowStatus;

class Created
{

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
