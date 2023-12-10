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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Vinkla\Hashids\Facades\Hashids;

class SendPrivacyAndCreditGuideNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    private readonly ?Models\PrivacyDisclosure $privacyDisclosure;

    public function __construct(private readonly Models\Person $person)
    {
        $this->privacyDisclosure = $person->privacyDisclosure;
    }

    public function handle(SMS $sms)
    {
        if (! $this->privacyDisclosure) {
            Log::error('No current privacy disclosure record for {person}', [
                'person' => $this->person->id,
            ]);

            return;
        }

        if (Str::of($this->privacyDisclosure->phone)->toMobileNumber()->isEmpty()) {
            Log::error('PCCG for person {person} has no mobile phone', [
                'person' => $this->person->id,
            ]);

            return;
        }

        if (! $this->privacyDisclosure->url) {
            Log::error('PCCG not generated for person {person}', [
                'person' => $this->person->id,
            ]);

            return;
        }

        $sms->send(
            to: $this->privacyDisclosure->phone,
            message: __('sms.privacy', [
                'name' => $this->privacyDisclosure->name,
                'url' => vsprintf('%s/%s/%s', [
                    getNodifiDataUrl(),
                    'privacy',
                    Hashids::encode($this->person->id),
                ]),
            ])
        );
    }
}
