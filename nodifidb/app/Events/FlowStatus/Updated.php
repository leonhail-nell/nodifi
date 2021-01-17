<?php

namespace App\Events\FlowStatus;

class Updated
{

    public $flowStatus;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($flowStatus)
    {
        $this->flowStatus = $flowStatus;
    }
}
