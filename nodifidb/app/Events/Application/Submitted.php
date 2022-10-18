<?php

namespace App\Events\Application;

use Illuminate\Support\Facades\Log;

class Submitted
{
    public $application;
    public $user;
    public $client;
    public $eventName;
    public $ip;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($application, $authUser, $data)
    {
        $this->user = $authUser;
        $this->client = $data['client'] ?? null;
        $this->application = $application;
        $this->eventName = $application::EVENTS['submitted'];
        $this->ip = $data['ip'];
        $this->flow = $data['flow'];
    }
}
