<?php

namespace App\Listeners;

use App\Events\StepStatus\Updated as StepStatusUpdated;
use App\Nodifi\Services\EvaluateStepStatesService as EvaluateService;

class StepEventSubscriber
{
    public function evaluateAllStepStates(StepStatusUpdated $event)
    {
        (new EvaluateService($event->flowStatus, false))->process();
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            StepStatusUpdated::class,
            self::class.'@evaluateAllStepStates'
        );
    }
}
