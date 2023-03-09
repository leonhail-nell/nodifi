<?php

namespace App\Events\Application;

class Submitted
{
    public $application;

    public $client;

    public $eventName;

    public $flow;

    public $ip;

    public $user;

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
