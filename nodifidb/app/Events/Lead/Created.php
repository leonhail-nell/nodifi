<?php

namespace App\Events\Lead;

class Created
{

    public $lead;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($lead)
    {
        $this->lead = $lead;
        $this->eventName = $lead::EVENTS['created'];
    }
}
