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

    public $inviteData;

    const DEFAULT_TEMPLATE_PATH = 'sms/templates/tenant-default';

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
        if (! blank($this->inviteData['mobile'])) {

            SmsSender::send([
                'sms_text'      =>  view($this->template(), $this->inviteData)->render(),
                'mobile_number' =>  $this->inviteData['mobile'],
                'sender_id'     =>  $this->inviteData['sender']
            ]);

            Log::info('JOB SendInviteToEditSMS', [
                'template'       =>  view($this->template(), $this->inviteData)->render(),
                'mobile'         =>  $this->inviteData['mobile'],
                'sender'         =>  $this->inviteData['sender']
            ]);
        }
    }

    private function template(string $template = 'tenant-default') : string
    {
        $result = Arr::first(config('nodifi-api-service-invite.templates') , function ($value) use($template) 
        {
            return $value['slug'] == $template && $value['type'] == 'sms';

        });

        return $result['path'] ?? self::DEFAULT_TEMPLATE_PATH;
    }
}
