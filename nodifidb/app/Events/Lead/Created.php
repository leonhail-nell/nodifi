<?php

namespace App\Events\Lead;

class Created
{

    public $lead, $eventName;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($lead, $eventName)
    {
        $this->lead = $lead;
        $this->eventName = $eventName;
    }
}
