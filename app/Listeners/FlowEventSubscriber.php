<?php

namespace App\Listeners;

use App\Events\FlowStatus\Completed as FlowCompleted;
use App\Jobs\SendEmailToApplicationOwner;
use App\SupportingDocuments\Jobs\UploadSupportingDocuments;
use Illuminate\Events\Dispatcher;

class FlowEventSubscriber
{
    public function uploadSupportingDocumentsToBox(FlowCompleted $event): void
    {
        UploadSupportingDocuments::dispatch($event->flowStatus->application);
    }

    public function sendFlowCompletedEmail(FlowCompleted $event): void
    {
        SendEmailToApplicationOwner::dispatch($event->flowStatus->application, $event->flowStatus->flow, $event->authUser);
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events)
    {
        $events->listen(
            FlowCompleted::class,
            [static::class, 'sendFlowCompletedEmail'],
        );

        $events->listen(
            FlowCompleted::class,
            [static::class, 'uploadSupportingDocumentsToBox'],
        );
    }
}
