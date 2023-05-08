<?php

namespace App\Listeners;

use App\Events\Group\Created;
use Illuminate\Events\Dispatcher;

class GroupEventSubscriber
{
    public function addAutoSlug($event)
    {
        $group = $event->record;
        $group->slug = $group->id + 100000;
        $group->save();
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events)
    {
        $events->listen(Created::class, self::class.'@addAutoSlug');
    }
}
