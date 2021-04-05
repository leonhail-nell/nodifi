<?php

namespace App\Events\Application;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\User;

class Invited
{
    public $user, $application, $url;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($user, $application, $param = null)
    {
        $creator = $application->creator;

        if (!empty($user)) {

            $app_user = $application->users()->find($user->id);
            if (empty($app_user))
                $application->users()->save($user);

        } else {

            $user = new User;
            $user->username = $param['email'];
            $user->email = $param['email'];
            $user->organisation()->associate($creator->organisation);
            $user->active = 1;
            $user->save();
            
            $application->users()->save($user);
        }

        $this->application = $application;
        $this->user = $user;
        $this->url = $param['url'] ?? null;

        Log::info('EVENT applicant invited to edit', ['application' => $application, 'user' => $user, 'param' => $param]);

    }

}
