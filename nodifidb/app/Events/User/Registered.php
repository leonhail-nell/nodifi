<?php

namespace App\Events\User;

use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;

class Registered
{

    public $user, $event_name;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($user, $event_name)
    {
        Log::info('EVENT user registered', ['user' => $user]);
        $this->user = $user;
        $this->event_name = $event_name;
    }
}
