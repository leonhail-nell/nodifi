<?php

namespace App\Listeners;

use App\Http\Controllers\EmailController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Traits\EmailData;

use App\Events\FlowStatus\Completed as FlowCompleted;

class FlowEventSubscriber
{
    use EmailData;
    
    public function sendUsersStaffFlowCompletedByApplicantEmail($event)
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
                ];

                $email = new EmailController((object) $emailData);
                $email->sendMail();
            }
            
            Log::info('Listen sendUsersStaffFlowCompletedByApplicantEmail', [
                "sent to: ".json_encode($recipients),
            ]);
        }
        
        Log::info('Listen sendUsersStaffFlowCompletedByApplicantEmail', [
            "user: {$user->username}",
            "application: {$application->id}",
            "flowStatus: {$flowStatus->id}",
        ]);
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            FlowCompleted::class,
            self::class.'@sendUsersStaffFlowCompletedByApplicantEmail'
        );
    }
}
