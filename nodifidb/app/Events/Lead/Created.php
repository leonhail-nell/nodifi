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
        $this->user = (!$lead->application->isGuest()) ? Auth::user() : null;
        $this->eventName = $lead::EVENTS['created'];
        $this->ip = request()->server('REMOTE_ADDR');
    }
}
