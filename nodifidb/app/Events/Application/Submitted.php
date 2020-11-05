<?php

namespace App\Events\Application;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class Submitted
{
    public $user, $application;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($application)
    {
        Log::info('EVENT application submitted', ['application' => $application]);
        $this->application = $application;
        $this->user = Auth::User();
    }

}
