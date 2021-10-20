<?php

namespace App\Events\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TriggeredService
{
    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($serviceEventName)
    {
        $this->user        = Auth::user();
        $this->eventName   = $serviceEventName;
    }
}
