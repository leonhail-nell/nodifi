<?php

namespace App\Events\Application;

class Updated
{
    public $application;

    public $data;

    public ?string $eventName;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($application, $data = null)
    {
        $this->application = $application;
        $this->eventName = $application::EVENTS['updated'] ?? null;
        $this->data = $data;
    }
}
