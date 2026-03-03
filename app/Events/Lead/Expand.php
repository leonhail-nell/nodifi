<?php

namespace App\Events\Lead;

use Illuminate\Foundation\Events\Dispatchable;

class Expand
{
    use Dispatchable;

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
