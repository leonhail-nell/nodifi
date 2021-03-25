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

        $this->addDefaultRole($user);
        $this->addDefaultSetting($user);

        Log::info('EVENT user updated', ['user' => $user]);
    }

    /**
     * note:
     *
     * * A user will always have a registered role.
     * * So this will assure that:
     *
     * * 1) If a user is updated and for any reason it's registered role is removed, this will just add it back.
     * * 2) If a user is created and it will always have a registered role
     */
    private function addDefaultRole($user)
    {
        // default
        $registeredRole = '5-1';

        $hasRegistered = $user->roles()->where('id', $registeredRole)->exists();

        if ($hasRegistered) return;

        $user->roles()->syncWithoutDetaching([$registeredRole]);
    }

    private function addDefaultSetting($user)
    {
        // default
        $setting = [
            'bid' => 0,
            'b2b' => 0,
        ];

        $user->userSetting()->updateOrCreate(['settingable_id' => $user->id], $setting);
    }
}
