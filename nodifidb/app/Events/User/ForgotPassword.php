<?php

namespace App\Events\User;

use Illuminate\Support\Facades\Log;

class ForgotPassword
{

    public $user, $token, $url;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->user = $data['user'];
        $this->token = $data['token'];
        $this->url = $data['url'];
        Log::info('EVENT user forgot password', ['user' => $this->user]);
    }
}
