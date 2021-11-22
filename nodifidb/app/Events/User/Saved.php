<?php

namespace App\Events\User;

use Illuminate\Support\Facades\Log;

class Saved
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

        Log::debug('EVENT user updated', ['user' => $user]);
    }
}
