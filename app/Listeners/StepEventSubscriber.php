<?php

namespace App\Listeners;

use App\Events\StepStatus\Updated as StepStatusUpdated;
use App\Nodifi\Services\EvaluateStepStatesService as EvaluateService;
use Illuminate\Events\Dispatcher;

class StepEventSubscriber
{
    public function evaluateAllStepStates(StepStatusUpdated $event)
    {
        (new EvaluateService($event->flowStatus, false))->process();
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events)
    {
        $events->listen(
            StepStatusUpdated::class,
            self::class.'@evaluateAllStepStates'
        );
    }
}
