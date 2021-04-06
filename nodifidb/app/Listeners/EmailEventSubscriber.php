<?php

namespace App\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

use App\Events\User\Registered as UserRegistered;
use App\Events\User\Login as NewUserLoggedIn;
use App\Events\User\ForgotPassword as UserForgotPassword;
use App\Events\Application\Invited;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\EmailController;
use App\Traits\EmailData;
use App\Models\Application\Application;

use App\Traits\EventData;

class EmailEventSubscriber implements ShouldQueue
{
    use EmailData;

    /**
     * Handle application submitted events.
     */
    public function sendCompletedFlowSalesforceSupportEmail($event)
    {

        $user = $event->user;
        $organisation = isset($user->organisation) ? $user->organisation->name : "Nodifi";

		$to = config('mail.to.override.on') ? config('mail.to.override.address') : $user->email;
		
        $emailData = [
            'to' => $to,
            'subject' => $organisation . " Application Form Completed",
            'body' => $this->getsubmittedAppEmailBody($event, "Salesforce Support"),
            'template' => 'emails/templates/internal/sales-support/completed-flow'
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();

        Log::info('LISTEN sendSubmittedAppEmail', [
        	'sent to: '.$to, 
        	'user: '. $event->application->guid, 
        	'email: ' . $event->user->email
        	]);
    }

    
    /**
     * Handle invited applicant events.
     */
    public function sendUsersApplicantInviteToEditEmail($event)
    {
        
        $user = $event->user;

        $domain = tenant()->domains;
        $tenant = explode('.', array_pop($domain))[0];
		
		$to = config('mail.to.override.on') ? config('mail.to.override.address') : $user->email;
		
        $emailData = [
            'to' => $to,
            'subject' => "Welcome to " . ucwords($tenant),
            'body' =>  $this->getInviteApplicantEmailBody($event),
            'template' => 'emails/templates/users/applicant/invite-to-edit',
        ];

        $email = new EmailController((object) $emailData);
        $email->sendMail();
        
        
        
        Log::info('LISTEN sendUsersApplicantInviteToEditEmail' , [
        	'sent to: '.$to, 
        	'user: '. $event->user->username, 
        	'email: '. $event->user->email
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
            Invited::class,
            'App\Listeners\EmailEventSubscriber@sendUsersApplicantInviteToEditEmail'
        );

       /* $events->listen(
            ApplicationSubmitted::class,
            'App\Listeners\EmailEventSubscriber@sendCompletedFlowSalesforceSupportEmail'
        );*/

    }
}

?>