<?php

namespace App\Events\Calculation;

use Illuminate\Foundation\Events\Dispatchable;

class Calculate
{
    use Dispatchable;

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
