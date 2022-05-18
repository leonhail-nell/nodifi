<?php

namespace App\Jobs;

use App\Nodifi\Facades\SmsSender;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class SendInviteToEditSMS implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The translation key we should fallback to if the given template cannot be found.
     */
    const DEFAULT_TRANSLATION_KEY = 'sms.nodifi.invite_applicant';

    public $inviteData;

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
        if (! blank($this->inviteData['mobile']) && !blank($this->inviteData['url']) ) {

            SmsSender::send([
                'sms_text' => __($this->template(), $this->inviteData),
                'mobile_number' => $this->inviteData['mobile'],
                'sender_id' => $this->inviteData['sender'],
            ]);

            Log::info('JOB SendInviteToEditSMS', [
                'message'        =>  __($this->template(), Arr::except($this->inviteData, 'url')),
                'mobile'         =>  $this->inviteData['mobile'],
                'sender'         =>  $this->inviteData['sender'],
            ]);
        }
    }

    private function template(string $template = 'tenant-default'): string
    {
        return Arr::first(config('nodifi-api-service-invite.templates'), function ($value) use ($template) {
            return $value['slug'] == $template && $value['type'] == 'sms';
        })['path'] ?? self::DEFAULT_TRANSLATION_KEY;
    }
}
