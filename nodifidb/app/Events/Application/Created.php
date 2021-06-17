<?php

namespace App\Events\Application;

class Created
{
    public $application, $data;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($application, $data = null)
    {
        $this->application = $application;
        $this->data        = $data;
    }
}
