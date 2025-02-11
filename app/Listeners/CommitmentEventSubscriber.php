<?php

namespace App\Listeners;

use App\Events\Commitment\Created;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Auth;

class CommitmentEventSubscriber
{
    public function attachCommitter($event)
    {
        $authUser = Auth::user();
        $commitment = $event->commitment;

        if ($commitment->committer || is_null($authUser)) {
            return;
        }

        $commitment->committer()->associate($authUser)->save();
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events)
    {
        $events->listen(Created::class, [self::class, 'attachCommitter']);
    }
}
