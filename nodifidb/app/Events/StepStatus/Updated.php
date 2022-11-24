<?php

namespace App\Events\StepStatus;

class Updated
{
    public $stepStatus;

    public $flowStatus;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($stepStatus)
    {
        $this->stepStatus = $stepStatus;
        $this->flowStatus = $stepStatus->flowStatus;
    }
}
