<?php

namespace App\Events\Lead;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Created
{

    public $lead, $data;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($lead)
    {
        $this->lead = $lead;
        $this->authUser = Auth::user();
        $this->eventName = $lead::EVENTS['created'];
        $this->ip = request()->server('REMOTE_ADDR');

        Log::info('EVENT App\Events\Lead\Created');

        Log::info('$this->lead ', array($lead));
        Log::info('$this->authUser ', array($this->authUser));
        Log::info('$this->eventName ', array($this->eventName));
        Log::info('$this->ip ', array($this->ip));
    }
}
