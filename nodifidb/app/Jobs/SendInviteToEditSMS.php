<?php

namespace App\Jobs;

use App\Nodifi\SMS\SendSMS;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendInviteToEditSMS implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
        $data = $this->inviteData;

        $message = $this->getTemplate(config('nodifi-api-service-invite.templates'), $this->inviteData['template']);
        
        $messageArr = $this->explodeString($message);

        $firstName = ''; // define this because name is not required

        foreach ($data as $key => $value) {

            //define the variables
            ${$key} = $value;

            //check if variable exist in the text template then replace it with actual value
            if (in_array($key, $messageArr))
            {
                $message = str_replace("{$key}", ${"$key"}, $message);
            }       
   
        }

        //remove all the curly braces
        $message = preg_replace('/[{}]/', '', $message);
       
        if (!blank($mobile)) {

            $smsClass = new SendSMS([
                'sms_text'      =>  $message,
                'mobile_number' =>  $mobile,
                'sender_id'     =>  $sender
            ]);
            return $smsClass->send();

        }
    }
       

    private function getTemplate($arr, $template)
    {
        foreach ($arr as $value) {

            if ($value['slug'] == $template && $value['type'] == 'sms') {
                return $value['text'];
            }
        }

    }

    private function explodeString($text)
    {
        $text = preg_replace("/[^a-zA-Z 0-9]+/", " ", $text);
        return explode(" ", $text);
    }
}
