<?php

namespace App\Events\Application;

use Illuminate\Support\Facades\Auth;

class Submitted
{
    public $application, $user, $client, $eventName;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($application, $authUser)
    {
        $this->user         = $authUser;
        $this->client       = $authUser->token()->client->id;
        $this->application  = $application;
        $this->eventName    = $application::EVENTS['submitted'];
    }
}
