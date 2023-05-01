<?php

namespace App\Listeners;

use App\Events\FlowStatus\Completed as FlowCompleted;
use App\Http\Controllers\EmailController;
use App\SupportingDocuments\Jobs\UploadSupportingDocuments;
use App\Traits\EmailData;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Log;

class FlowEventSubscriber
{
    use EmailData;

    public function sendFlowCompletedByApplicantEmail($event)
    {
        $flowStatus = $event->flowStatus;
        $flow = $flowStatus->flow;
        $application = $flowStatus->application;

        $applicant = $event->authUser; // the user who completed the flow / application

        $tagInvite = $flow->tags()->where('name', 'invite')->exists();
        $isTickNFlick = $application->leads()->where('form', 'Tick n Flick')->exists();

        $send = false;

        if ($tagInvite) {
            if (! $isTickNFlick) {
                $send = true;
            }
        }

        if ($send) {
            $appPeople = $application->people();

            $applicantPerson = $applicant ? $appPeople->where('email', $applicant->email)->first() : null;

            $recipients = $application->users();
            $recipients = $applicant ? $recipients->whereNotIn('id', [$applicant->id]) : $recipients;
            $recipients = $recipients->pluck('email')->toArray();

            foreach ($recipients as $recipient) {
                $emailData = [
                    'to' => $recipient,
                    'subject' => 'Application Form Completed',
                    'body' => $this->getFlowCompletedByApplicantBody($application, $applicant, $applicantPerson),
                    'template' => 'emails/templates/users/staff/flow-completed-by-applicant',
                    'application' => $application,
                ];

                $email = new EmailController((object) $emailData);
                $email->sendMail();
            }

            Log::info('Listen sendUsersStaffFlowCompletedByApplicantEmail', [
                'sent to: '.json_encode($recipients), 'application : '.$application->id,
            ]);
        }
    }

    public function uploadSupportingDocumentsToBox(FlowCompleted $event): void
    {
        UploadSupportingDocuments::dispatch($event->flowStatus->application);
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events)
    {
        $events->listen(
            FlowCompleted::class,
            [static::class, 'sendFlowCompletedByApplicantEmail'],
        );

        $events->listen(
            FlowCompleted::class,
            [static::class, 'uploadSupportingDocumentsToBox'],
        );
    }
}
