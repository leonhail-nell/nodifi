<?php

namespace App\Events\Application;

use Illuminate\Foundation\Events\Dispatchable;

class Created
{
    use Dispatchable;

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
