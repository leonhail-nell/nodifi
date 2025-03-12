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

class SendPrivacyAndCreditGuideNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(public readonly Models\PrivacyDisclosure $privacyDisclosure) {}

    public function handle(SMS $sms)
    {
        if (Str::of($this->privacyDisclosure->phone)->toMobileNumber()->isEmpty()) {
            Log::error('Privacy Disclosure {id} has no mobile phone', [
                'id' => $this->privacyDisclosure->id,
            ]);

            return;
        }

        if (! $this->privacyDisclosure->url) {
            Log::error('Privacy Disclosure {id} has no URL', [
                'id' => $this->privacyDisclosure->id,
            ]);

            return;
        }

        $success = $sms->send(
            to: $this->privacyDisclosure->phone,
            message: __($this->privacyDisclosure->application?->isConsumer() ? 'sms.privacy.consumer' : 'sms.privacy.commercial', [
                'name' => $this->privacyDisclosure->name,
                'url' => vsprintf('%s/%s/%s', [
                    getNodifiDataUrl(),
                    'privacy',
                    Hashids::encode($this->privacyDisclosure->id),
                ]),
            ]),
            sender: $this->privacyDisclosure->application->sms_sender,
        );

        if ($success) {
            $this->privacyDisclosure->update([
                'sent_at' => Date::now(),
            ]);
        }
    }
}
