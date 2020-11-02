<?php

namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

use App\Events\Application\Created as ApplicationCreated;
use App\Events\Application\Submitted as ApplicationSubmitted;
use App\Events\User\Registered as UserRegistered;
use App\Events\User\Login as NewUserLoggedIn;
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
            'to' => 'mary.tapar@positivelendingsolutions.com.au', //$event->user->email,
            'subject' => 'Welcome to your '. $organisation .'finance application',
            'body' => $this->completedApp($event),
            'template' => "welcome",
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
            'to' => 'mary.tapar@positivelendingsolutions.com.au', //$event->user->email,
            'subject' => $organisation . "Application Form Completed Support", //should I get the Partner Name?
            'body' => $this->completedFlow($event, "Sales Support"),
            'template' => $this->getCompletedFlowEmailTemplate("Sales Support")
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
            'to' => 'mary.tapar@positivelendingsolutions.com.au', //$event->user->email,
            'subject' => $organisation . "Application Form Completed SF",
            'body' => $this->completedFlow($event, "Salesforce Support"),
            'template' => $this->getCompletedFlowEmailTemplate("Salesforce Support")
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

        $emailData = [
            'to' => 'vianca.aquino@positivegroup.com.au',
            'cc' => 'mary.tapar@positivelendingsolutions.com.au',
            'subject' => "Welcome to " . $organisation,
            'body' =>  $this->registeredUser($event),
            'template' => $this->getWelcomeEmailTemplate($user)
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();

        Log::info('LISTEN sendUserWelcomeEmail' , ['user: '. $event->user->username, 'email: '. $event->user->email]);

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
            'App\Listeners\EmailEventSubscriber@sendCompletedFlowSalesforceSupportEmail'
        );

        $events->listen(
            ApplicationSubmitted::class,
            'App\Listeners\EmailEventSubscriber@sendCompletedFlowSalesforceSupportEmail'
        );

        $events->listen(
            UserRegistered::class,
            'App\Listeners\EmailEventSubscriber@sendUserWelcomeEmail'
        );
    }
}

?>