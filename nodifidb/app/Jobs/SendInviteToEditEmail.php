<?php

namespace App\Jobs;

use App\Http\Controllers\EmailController;
use App\Traits\EmailData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendInviteToEditEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    use EmailData;

    protected $inviteData;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($inviteData)
    {
        $this->inviteData = $inviteData;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $user = $this->inviteData['user'];
        $tenant = ucwords(getCurrentTenant());
        $to = config('mail.to.override.on') ? config('mail.to.override.address') : $user->email;
        $body = $this->getInviteApplicantEmailBody($this->inviteData);

        (new EmailController((object) [
            'to'       => $to,
            'bcc'      => config('mail.bcc.web_support.address'),
            'subject'  => "Welcome to $tenant",
            'body'     =>  $body,
            'template' => 'emails/templates/users/applicant/invite-to-edit',
        ]))->sendMail();

        Log::info('LISTEN sendUsersApplicantInviteToEditEmail', [
            "sent to: $to",
            "user: {$user->username}",
            "email: {$user->email}",
            "url: {$body['url']}",
        ]);
    }
}
