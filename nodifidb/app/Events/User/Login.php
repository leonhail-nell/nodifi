<?php

namespace App\Events\User;

use Illuminate\Support\Facades\Log;

class Login
{

    public $user, $event_name;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($user, $event_name)
    {
        Log::info('EVENT application login', ['user' => $user]);
        $this->user = $user;
        $this->event_name = $event_name;
    }

}
