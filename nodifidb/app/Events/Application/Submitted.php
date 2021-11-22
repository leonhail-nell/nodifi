<?php

namespace App\Events\Application;

use Illuminate\Support\Facades\Auth;

class Submitted
{
    public $application, $user, $client, $eventName, $ip;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($application, $authUser, $data)
    {
        $this->user         = $authUser;
        $this->client       = (!$application->isGuest()) ? $authUser->token()->client->id : null;
        $this->application  = $application;
        $this->eventName    = $application::EVENTS['submitted'];
        $this->ip           = $data['ip'];
        $this->flow         = $data['flow'];
    }
}
