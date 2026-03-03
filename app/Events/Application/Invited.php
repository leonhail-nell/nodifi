<?php

namespace App\Events\Application;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class Invited
{
    use Dispatchable;

    public $user;

    public $application;

    public $urlRedirect;

    public $eventName;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($user, $application, $urlRedirect)
    {
        $this->user = $user;
        $this->application = $application;
        $this->urlRedirect = $urlRedirect;
        $this->eventName = $application::EVENTS['invite'];

        Log::info('EVENT applicant invited to edit', ['application' => $application, 'invitee' => $user, 'host' => Auth::id()]);
    }
}
