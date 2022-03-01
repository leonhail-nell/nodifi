<?php

namespace App\Listeners;

use App\Events\Application\Invited;
use App\Events\FlowStatus\Completed as FlowCompleted;
use App\Events\User\Registered as UserRegistered;
use App\Http\Controllers\EmailController;
use App\Traits\EmailData;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class EmailEventSubscriber implements ShouldQueue
{
    use EmailData;

    /**
     * Handle application submitted events.
     */
    public function sendCompletedFlowSalesforceSupportEmail($event)
    {
        $user = $event->user;

        $to = config('mail.to.override.on') ? config('mail.to.override.address') : $user->email;

        $emailData = [
            'to' => $to,
            'subject' => 'Nodifi Application Form Completed',
            'body' => $this->getsubmittedAppEmailBody($event, 'Salesforce Support'),
            'template' => 'emails/templates/internal/sales-support/completed-flow',
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();

        Log::info('LISTEN sendSubmittedAppEmail', [
            'sent to: '.$to,
            'user: '.$event->application->guid,
            'email: '.$event->user->email,
            ]);
    }

    /**
     * Handle invited applicant events.
     */
    public function sendUsersApplicantInviteToEditEmail($event)
    {
        $user = $event->user;
        $tenant = ucwords(getCurrentTenant());
        $to = config('mail.to.override.on') ? config('mail.to.override.address') : $user->email;
        $body = $this->getInviteApplicantEmailBody($event);

        $emailData = [
            'to'       => $to,
            'bcc'      => config('mail.bcc.web_support.address'),
            'subject'  => "Welcome to $tenant",
            'body'     =>  $body,
            'template' => 'emails/templates/users/applicant/invite-to-edit',
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();

        Log::info('LISTEN sendUsersApplicantInviteToEditEmail', [
            "sent to: $to",
            "user: {$event->user->username}",
            "email: {$event->user->email}",
            "url: {$body['urlRedirect']}",
        ]);
    }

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
        }
    }

    public function sendUsersWelcomeEmail($event)
    {
        $userEmail = $event->user->email;

        $email = new EmailController($this->getEmailData('welcomeUsers', $userEmail));
        $email->sendMail();

        Log::info('LISTEN sendUsersWelcomeEmail', ['sent to: '.$userEmail]);
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            Invited::class,
            self::class.'@sendUsersApplicantInviteToEditEmail'
        );

        /* $events->listen(
             ApplicationSubmitted::class,
             self::class . '@sendCompletedFlowSalesforceSupportEmail'
         );*/

        $events->listen(
            FlowCompleted::class,
            self::class.'@sendUsersStaffFlowCompletedByApplicantEmail'
        );

        /*
                // DAVE NOTE - 2021-05-27 :
                // I have fixed disabled this, as its being sent during the invite to applicant feature, which is undesired and causing issues with users on PROD.
                // Once we have fixed this issue (it should not send to invitees, but should when a b2b user is registered) we will re-enable it
                // Until then, don't register any new users, becasue they will not recieve the welcome email.

                $events->listen(
                    UserRegistered::class,
                    self::class . '@sendUsersWelcomeEmail'
                );
        */
    }
}
