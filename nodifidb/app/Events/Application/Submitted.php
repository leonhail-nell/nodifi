<?php

namespace App\Events\Application;

use Illuminate\Support\Facades\Log;

class Submitted
{
    public $user, $application, $event_name;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($user, $application, $event_name)
    {
        Log::info('EVENT application created', ['user' => $user]);
        $this->user = $user;
        $this->application = $application;
        $this->event_name = $event_name;
    }

}
