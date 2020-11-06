<?php

namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

use App\Events\Application\Created as ApplicationCreated;
use App\Events\Application\Submitted as ApplicationSubmitted;
use App\Events\User\Registered as UserRegistered;
use App\Events\User\Login as NewUserLoggedIn;
use App\Events\User\ForgotPassword as UserForgotPassword;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\EmailController;
use App\Traits\EmailData;
use App\Models\Application\Application;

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
            'template' => $this->getEmailTempalate('created.app.applicant')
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
            'template' => $this->getEmailTempalate('submitted.app.sales')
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
            'template' => $this->getEmailTempalate('submitted.app.sf')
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

        $eventRole = 'welcome.staff';

        if (isset($user->role)) {

            if ($user->role->name == 'Applicant') {
                $eventRole = 'welcome.applicant';
            }
        }

        $emailData = [
            'to' => (config('app.env') == 'testing' || config('app.env') == 'local') ? config('mail.test.address') : $user->email,
            'subject' => "Welcome to " . $organisation,
            'body' =>  $this->getregisteredUserEmailBody($event),
            'template' => $this->getEmailTempalate($eventRole)
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();

        Log::info('LISTEN sendUserWelcomeEmail' , ['user: '. $event->user->username, 'email: '. $event->user->email]);

    }
    
    /**
     * Handle user reset password events.
     */
    public function sendUserForgotPasswordEmail($event)
    {

        $user = $event->user;
        $organisation = isset($user->organisation) ? $user->organisation->name : "Nodifi";

        $eventRole = 'forgot.password.staff';

        if (isset($user->role)) {

            if ($user->role->name == 'Applicant') {
                $eventRole = 'forgot.password.applicant';
            }
        }

        $emailData = [
            'to' => (config('app.env') == 'testing' || config('app.env') == 'local') ? config('mail.test.address') : $user->email,
            'subject' => $organisation." Password Setup",
            'body' =>  $this->getForgotPasswordUserEmailBody($event),
            'template' => $this->getEmailTempalate($eventRole)
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();

        Log::info('LISTEN sendUserForgotPasswordEmail' , ['user: '. $event->user->username, 'email: '. $event->user->email]);

    }
    

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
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

        $events->listen(
            UserRegistered::class,
            'App\Listeners\EmailEventSubscriber@sendUserWelcomeEmail'
        );
        
        $events->listen(
            UserForgotPassword::class,
            'App\Listeners\EmailEventSubscriber@sendUserForgotPasswordEmail'
        );
    }
}

?>