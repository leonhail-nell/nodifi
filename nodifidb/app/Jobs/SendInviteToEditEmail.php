<?php

namespace App\Jobs;

use App\Http\Controllers\EmailController;
use App\Traits\EmailData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class SendInviteToEditEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    use EmailData;

    protected $inviteData;

    const DEFAULT_TEMPLATE_PATH = 'emails.templates.users.applicant.invite-to-edit';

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
        (new EmailController((object) [
            'to'            => $this->recipient($this->inviteData['user']->email),
            'subject'       => "Welcome",
            'body'          =>  $this->inviteData['body'],
            'template'      =>  $this->template(),
            'application'   => $this->inviteData['application'],
        ]))->sendMail();

        Log::info('JOB SendInviteToEditEmail', [
            'recipient' => $this->recipient($this->inviteData['user']->email),
            'user' => $this->inviteData['user']->username,
            'email' => $this->inviteData['user']->email,
            'url' => $this->inviteData['body']['url'] ?? null
        ]);
    }

    private function template(string $template = 'tenant-default') : string
    {
        return Arr::first(config('nodifi-api-service-invite.templates'), function ($value) use ($template) {
            return $value['slug'] == $template && $value['type'] == 'email';
        })['path'] ?? self::DEFAULT_TEMPLATE_PATH;
    }

    private function recipient(string $email) : string
    {
        return config('mail.to.override.on') ? config('mail.to.override.address') : $email;
    }
}
