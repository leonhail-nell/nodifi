<?php

namespace App\Listeners;

use App\Box\Jobs\CreateFoldersForApplication;
use App\Events\Application\Created;
use App\Events\Application\Updated;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Auth;

class ApplicationEventSubscriber
{
    public function attachOwner($event)
    {
        $authUser = Auth::user();
        $application = $event->application;

        if ($application->owner || is_null($authUser)) {
            return;
        }

        $application->owner()->associate($authUser)->save();
    }

    public function attachOwnerToUser($event)
    {
        $application = $event->application;

        if (($owner = $application->owner) && is_null($application->users()->find($owner))) {
            $application->users()->save($owner);
        }
    }

    public function attachAuthUserToUsers($event)
    {
        $authUser = Auth::user();
        $application = $event->application;

        if (is_a($event, Created::class)) {
            $setting = 'attach_to_users_on_applications_created';
        } elseif (is_a($event, Updated::class)) {
            $setting = 'attach_to_users_on_applications_updated';
        }

        if (! isset($setting)) {
            return;
        }

        if ($authUser && $authUser->userSetting->{$setting} == 1) {
            if (is_null($application->users()->find($authUser))) {
                $application->users()->save($authUser);
            }
        }
    }

    public function createBoxFolder($event)
    {
        $application = $event->application;

        if (is_null($application->box)) {
            CreateFoldersForApplication::dispatch($application);
        }
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events)
    {
        $events->listen(Created::class, self::class.'@attachOwner');
        $events->listen(Created::class, self::class.'@attachOwnerToUser');
        $events->listen(Created::class, self::class.'@createBoxFolder');
        $events->listen(Created::class, self::class.'@attachAuthUserToUsers');
        $events->listen(Updated::class, self::class.'@attachAuthUserToUsers');
    }
}
