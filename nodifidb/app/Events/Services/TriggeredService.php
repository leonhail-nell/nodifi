<?php

namespace App\Events\Services;

use App\Models\Application\Application;
use Illuminate\Support\Facades\Auth;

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
