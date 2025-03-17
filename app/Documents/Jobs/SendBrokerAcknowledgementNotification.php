<?php

declare(strict_types=1);

namespace App\Documents\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application as Models;
use App\SMS\SMS;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Vinkla\Hashids\Facades\Hashids;

class SendBrokerAcknowledgementNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(public readonly Models\BrokerAcknowledgement $brokerAcknowledgement) {}

    public function handle(SMS $sms)
    {
        if (Str::of($this->brokerAcknowledgement->phone)->toMobileNumber()->isEmpty()) {
            Log::error('Broker Acknowledgement {id} has no mobile phone', [
                'id' => $this->brokerAcknowledgement->id,
            ]);

            return;
        }

        if (! $this->brokerAcknowledgement->url) {
            Log::error('Broker Acknowledgement {id} has no URL', [
                'id' => $this->brokerAcknowledgement->id,
            ]);

            return;
        }

        $success = $sms->send(
            to: $this->brokerAcknowledgement->phone,
            message: __('sms.broker_acknowledgement', [
                'name' => $this->brokerAcknowledgement->name ?? '',
                'url' => vsprintf('%s/%s/%s', [
                    getNodifiDataUrl(),
                    'broker-acknowledgement',
                    Hashids::encode($this->brokerAcknowledgement->id),
                ]),
            ]),
            sender: $this->brokerAcknowledgement->application->sms_sender ?? '',
        );

        if ($success) {
            $this->brokerAcknowledgement->update([
                'sent_at' => Date::now(),
            ]);
        }
    }
}
