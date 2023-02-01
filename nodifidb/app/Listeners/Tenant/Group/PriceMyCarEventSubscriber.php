<?php

namespace App\Listeners\Tenant\Group;

use App\Events\Lead\Created;
use App\Nodifi\Facades\SmsSender;
use Illuminate\Contracts\Queue\ShouldQueue;

class PriceMyCarEventSubscriber implements ShouldQueue
{
    const SENDER = 'PriceMyCar';

    const FE_ROUTE = '/leads/expand/';

    public function sendSMS($event)
    {
        $lead = $event->lead;

        if ($lead->form != 'Price My Car') {
            return;
        }

        $application = $lead->application;

        // if ($application->group->name != self::name) return;

        if (! is_null($lead)) {
            //* coming from leads, get the data from lead
            $name = $lead->person_1_first_name;
            $mobile = $lead->person_1_mobile;
        }

        //* check if application has primary person data

        $primaryPerson = $application->getPrimaryPerson();

        if (! empty($primaryPerson)) {
            $name = $primaryPerson->first_name;
            $mobile = $primaryPerson->mobile_phone;
        }

        // $link = getNodifiCloudUrl().self::FE_ROUTE.$application->guid.'?lead_id='.$lead->id.'&flow=flow-8-2';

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
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(Created::class, self::class.'@sendSMS');
    }
}
