<?php

namespace App\Events\User;

use App\User;
use Illuminate\Support\Facades\Log;

class Registered
{
    public $user;

    public $eventName;

    public $data;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($user)
    {
        $this->user = $user;
        $this->eventName = User::registeredEvent();
        $this->ip = request()->server('REMOTE_ADDR');

        Log::info('EVENT user registered', ['user' => $user]);
    }
}
