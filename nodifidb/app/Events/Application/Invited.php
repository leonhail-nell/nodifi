<?php

namespace App\Events\Application;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class Invited
{
    public $user, $application;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($user,$application)
    {
        Log::info('EVENT applicant invited to edit', ['application' => $application, 'user' => $user]);
        $this->application = $application;
        $this->user = $user;
    }

}
