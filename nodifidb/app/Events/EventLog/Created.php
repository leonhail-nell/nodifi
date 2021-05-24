<?php

namespace App\Events\EventLog;

class Created
{

    public $log;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($log)
    {
        $this->log = $log;
    }
}
