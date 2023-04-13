<?php

namespace App\Events\Bid;

class GeneratedPdf
{
    public $application;

    public $bid;

    public $eventName;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($bid, $application, $eventName)
    {
        $this->bid = $bid;
        $this->application = $application;
        $this->eventName = $eventName;
    }
}
