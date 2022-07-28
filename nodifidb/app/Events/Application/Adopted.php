<?php

namespace App\Events\Application;

use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Facades\Log;

class Adopted
{
    public User $user;

    public Application $application;

    public string $eventName;

    public function __construct(User $user, Application $application)
    {
        $this->user = $user;
        $this->application = $application;
        $this->eventName = $application::EVENTS['adopted'];

        Log::info('EVENT application was adopted', [
            'application' => $application,
            'user' => $user,
        ]);
    }
}
