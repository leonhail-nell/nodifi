<?php

namespace App\Events\Lead;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
class Submitted
{
    public $lead, $user, $client, $eventName, $ip;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($lead, $authUser, $ip)
    {
        $this->user         = $authUser;
        $this->client       = $authUser->token()->client->id;
        $this->lead         = $lead;
        $this->eventName    = $lead::EVENTS['submitted'];
        $this->ip           = $ip;

        Log::info('EVENT App\Events\Lead\Submitted');

        Log::info('$this->lead ', array($lead));
        Log::info('$this->authUser ', array($this->user));
        Log::info('$this->eventName ', array($this->eventName));
        Log::info('$this->ip ', array($this->ip));

    }
}
