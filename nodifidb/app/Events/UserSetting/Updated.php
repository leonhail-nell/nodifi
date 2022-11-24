<?php

namespace App\Events\UserSetting;

use Illuminate\Support\Facades\Log;

class Updated
{
    public $user_setting;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($resource)
    {
        $this->user_setting = $resource;
        Log::debug('EVENT user-setting updated', ['user-setting' => $resource]);
    }
}
