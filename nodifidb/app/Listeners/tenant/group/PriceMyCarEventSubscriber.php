<?php

namespace App\Listeners\tenant\group;

use App\Events\Lead\Created;
use App\Nodifi\SMS\SendSMS;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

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

        Log::debug('LISTEN PriceMyCarEventSubscriber. Start sending SMS');

        Log::debug('LISTEN PriceMyCarEventSubscriber. Lead: ', [$lead]);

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

        Log::info('LISTEN PriceMyCarEventSubscriber. Params: ', [$name, $mobile]);

        if (! empty($name) && empty(! $mobile)) {
            $params = [
                // 'sms_text'      =>  "Hi {$name},\nTo receive your Competitive finance quote, please click the link below.\n{$link}\n“No Cost, no obligation, and no impact to your credit score quote”.\nOnline Loans - Price my Car",
                'sms_text'      =>  "Hi {$name},\nThank you for requesting a finance quote. One of the team members from Online Loans Team will be in touch with you shortly to discuss.",
                'mobile_number' =>  $mobile,
                'sender_id'     =>  self::SENDER,
            ];

            $smsClass = new SendSMS($params);

            return $smsClass->send();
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
