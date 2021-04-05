<?php

namespace App\Events\User;

use Illuminate\Support\Facades\Log;

class Registered
{

    public $user;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($user)
    {
        $this->user = $user;

        Log::info('EVENT user registered', ['user' => $user]);
    }
}
