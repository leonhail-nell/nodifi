<?php

namespace App\Events\Bid;

class GeneratedPdf
{
    public $bid;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($bid, $eventName)
    {
        $this->bid = $bid;
        $this->application = $this->bid->application->first();
        $this->eventName = $eventName;
    }
}
