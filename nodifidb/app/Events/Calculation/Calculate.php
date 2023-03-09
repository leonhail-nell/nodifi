<?php

namespace App\Events\Calculation;

class Calculate
{
    public $application;

    public $calculation;

    public $eventName;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($calculation, $application)
    {
        $this->calculation = $calculation;
        $this->application = $application;
        $this->eventName = $calculation::createdEvent();
    }
}
