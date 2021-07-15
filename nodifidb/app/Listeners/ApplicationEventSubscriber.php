<?php

namespace App\Listeners;

use App\Events\Application\Created;

class ApplicationEventSubscriber
{
    public function createSubResource($event)
    {
        $application = $event->application;
        $application->sub()->create([]);
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(Created::class, self::class . '@createSubResource');
    }
}
