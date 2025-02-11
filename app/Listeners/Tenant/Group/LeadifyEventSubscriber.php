<?php

namespace App\Listeners\Tenant\Group;

use App\Events\Lead\Created;
use App\Nodifi\Facades\SmsSender;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Events\Dispatcher;

class LeadifyEventSubscriber implements ShouldQueue
{
    const SENDER = 'OnlineLoans';

    public function sendSMS($event)
    {
        $lead = $event->lead;

        if ($lead->form != 'Leadify') {
            return;
        }

        $name = $lead->person_1_first_name;
        $mobile = $lead->person_1_mobile;

        if (! empty($name) && ! empty($mobile)) {
            return SmsSender::send([
                'sms_text' => __('sms.online_loans.leads_quote', ['name' => $name]),
                'mobile_number' => $mobile,
                'sender_id' => self::SENDER,
            ]);
        }
    }

    /**
     * Register the listeners for the subscriber.
     */
    public function subscribe(Dispatcher $events)
    {
        $events->listen(Created::class, [self::class, 'sendSMS']);
    }
}
