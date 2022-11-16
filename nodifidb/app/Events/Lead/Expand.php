<?php

namespace App\Events\Lead;

class Expand
{
    public $lead;

    public $eventName;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($lead)
    {
        $this->lead = $lead;
        $this->eventName = $lead::EVENTS['expand'];
    }
}
