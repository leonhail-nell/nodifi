<?php

namespace App\Listeners;

use App\Events\Group\Created;

class GroupEventSubscriber
{   

    public function addAutoSlug($event) {
        $group = $event->group;
        $group->slug = $group->id + 100000;
        $group->save();
    }
    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(Created::class, self::class . '@addAutoSlug' );
    }
}
