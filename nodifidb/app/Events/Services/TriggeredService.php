<?php

namespace App\Events\Services;

use Illuminate\Support\Facades\Auth;
use App\Models\Application\Application;

class TriggeredService
{
    public $user;
    public $eventName;
    public ?Application $application;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($serviceEventName, ?Application $application = null)
    {
        $this->user = Auth::user();
        $this->eventName = $serviceEventName;
        $this->application = $application;
    }
}
