<?php

namespace App\Events\Application;

class Updated
{

    public $application;
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($application)
    {
        $this->application = $application;
    }
}
