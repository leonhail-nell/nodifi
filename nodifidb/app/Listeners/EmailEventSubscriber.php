<?php

namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

use App\Events\Application\Created as ApplicationCreated;
use App\Events\Application\Submitted as ApplicationSubmitted;
use App\Events\Application\Invited as ApplicationInvited;
use App\Events\User\Registered as UserRegistered;
use App\Events\User\Login as NewUserLoggedIn;
use App\Events\User\ForgotPassword as UserForgotPassword;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\EmailController;
use App\Traits\EmailData;
use App\Models\Application\Application;

use App\Http\Helpers\EventHelpers;

class EmailEventSubscriber implements ShouldQueue
{
    use EmailData;

    /**
     * Handle application submitted events.
     */
    public function sendCreatedAppEmail($event)
    {
        $user = $event->user;
        $organisation = isset($user->organisation) ? $user->organisation->name : "Nodifi";

        $emailData = [
            'to' => (config('app.env') == 'testing' || config('app.env') == 'local') ? config('mail.test.address') : $user->email,
            'subject' => 'Welcome to your '. $organisation .' finance application',
            'body' => $event->application,
            'template' => $this->getEmailTemplate('applicant.invite-to-edit')
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();
        
        Log::info('LISTEN sendCreatedAppEmail', ['application: ' . $event->application->guid, 'email: ' . $event->user->email]);
    }

    /**
     * Handle application submitted events.
     */
    public function sendCompletedFlowSalesSupportEmail($event)
    {
        $user = $event->user;
        $organisation = isset($user->organisation) ? $user->organisation->name : "Nodifi";

        $emailData = [
            'to' => (config('app.env') == 'testing' || config('app.env') == 'local') ? config('mail.test.address') : $user->email,
            'subject' => $organisation . " Application Form Completed",
            'body' => $this->getsubmittedAppEmailBody($event, "Salesforce Support"),
            'template' => $this->getEmailTemplate('sales-support.completed-flow')
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();

        Log::info('LISTEN sendSubmittedAppEmail', ['application: ' . $event->application->guid, 'email: ' . $event->user->email]);
    }

    /**
     * Handle application submitted events.
     */
    public function sendCompletedFlowSalesforceSupportEmail($event)
    {

        $user = $event->user;
        $organisation = isset($user->organisation) ? $user->organisation->name : "Nodifi";

        $emailData = [
            'to' => (config('app.env') == 'testing' || config('app.env') == 'local') ? config('mail.test.address') : $user->email,
            'subject' => $organisation . " Application Form Completed",
            'body' => $this->getsubmittedAppEmailBody($event, "Salesforce Support"),
            'template' => $this->getEmailTemplate('salesforce-support.completed-flow')
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();

        Log::info('LISTEN sendSubmittedAppEmail', ['application: ' . $event->application->guid, 'email: ' . $event->user->email]);
    }

    /**
     * Handle application submitted events.
     */
    public function sendUserWelcomeEmail($event)
    {

        $user = $event->user;
        $organisation = isset($user->organisation) ? $user->organisation->name : "Nodifi";

        $eventRole = 'staff.welcome';

        if (isset($user->role)) {

            if ($user->role->name == 'Applicant') {
                $eventRole = 'applicant.welcome';
            }
        }

        $emailData = [
            'to' => (config('app.env') == 'testing' || config('app.env') == 'local') ? config('mail.test.address') : $user->email,
            'subject' => "Welcome to " . $organisation,
            'body' =>  $this->getregisteredUserEmailBody($event),
            'template' => $this->getEmailTemplate($eventRole)
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();

        Log::info('LISTEN sendUserWelcomeEmail' , ['user: '. $event->user->username, 'email: '. $event->user->email]);

    }
    
    /**
     * Handle user reset password events.
     */
   /* public function sendUserForgotPasswordEmail($event)
    {

        $user = $event->user;
        $organisation = isset($user->organisation) ? $user->organisation->name : "Nodifi";
        
        $emailData = [
            'to' => (config('app.env') == 'testing' || config('app.env') == 'local') ? config('mail.test.address') : $user->email,
            'subject' => $organisation." Password Setup",
            'body' =>  $this->getForgotPasswordUserEmailBody($event),
            'template' => $this->getEmailTempalate('forgot.password')
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();

        Log::info('LISTEN sendUserForgotPasswordEmail' , ['user: '. $event->user->username, 'email: '. $event->user->email]);

    }*/
    
    /**
     * Handle invited applicant events.
     */
    public function sendUsersApplicantInviteToEditEmail($event)
    {
        
        $user = $event->user;
        $organisation = isset($user->organisation) ? $user->organisation->name : "Nodifi";

        $eventRole = 'applicant.invite-to-edit';

        $emailData = [
            'to' => (config('app.env') == 'testing' || config('app.env') == 'local') ? config('mail.test.address') : $user->email,
            'subject' => "Welcome to " . $organisation,
            'body' =>  $this->getInviteApplicantEmailBody($event),
            'template' => $this->getEmailTemplate($eventRole)
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();
        
        $eventName = Application::invitedEvent();
        $eventLog = [
            'event' => $eventName, 
            'user_id' => $user->id
        ];
        EventHelpers::eventLog($eventLog);
        
        Log::info('LISTEN sendUsersApplicantInviteToEditEmail' , ['user: '. $event->user->username, 'email: '. $event->user->email]);

    }
    

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
/*
		// disabling these temprarilly until we get all the nbugs resolved (mails going our while seeding, or hitting config errors, auth user not found on guest application events causing errors etc)
	
        $events->listen(
            ApplicationCreated::class,
            'App\Listeners\EmailEventSubscriber@sendCreatedAppEmail'
        );

        $events->listen(
            ApplicationSubmitted::class,
            'App\Listeners\EmailEventSubscriber@sendCompletedFlowSalesSupportEmail'
        );

        $events->listen(
            ApplicationSubmitted::class,
            'App\Listeners\EmailEventSubscriber@sendCompletedFlowSalesforceSupportEmail'
        );
*/
        $events->listen(
            ApplicationInvited::class,
            'App\Listeners\EmailEventSubscriber@sendUsersApplicantInviteToEditEmail'
        );
/*
        $events->listen(
            UserRegistered::class,
            'App\Listeners\EmailEventSubscriber@sendUserWelcomeEmail'
        );
        
        $events->listen(
            UserForgotPassword::class,
            'App\Listeners\EmailEventSubscriber@sendUserForgotPasswordEmail'
        ); */
    }
}

?>