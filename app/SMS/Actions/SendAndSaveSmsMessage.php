<?php

declare(strict_types=1);

namespace App\SMS\Actions;

use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\SmsMessage;
use App\SMS\SMS;
use RuntimeException;

class SendAndSaveSmsMessage
{
    public function __construct(
        private SMS $sms,
    ) {
    }

    public function __invoke(
        Application $application,
        string $message,
        ?Person $person = null,
        ?string $mobileNumber = null,
    ): SmsMessage {
        throw_unless(
            is_null($person) || $person?->application?->is($application),
            ApplicationException::personNotAssociated($application)
        );

        throw_if(
            filled($person) && is_null($person->mobile_phone),
            new RuntimeException('Person does not have a mobile phone number.')
        );

        $smsStatus = $this->sms->sendSync(
            to: $person?->mobile_phone ?: $mobileNumber,
            message: $message,
            sender: $application->smsSender ?: 'Nodifi',
        );

        return $application->smsMessages()->save(
            SmsMessage::make([
                'message' => $message,
                'mobile_number' => $person?->mobile_phone ?: $mobileNumber,
                'status' => $smsStatus->smsStatus(),
                'external_id' => $smsStatus->id,
                'delivered_on' => $smsStatus->deliveredDateTime(),
                'sms_from_name' => $application->smsSender ?: 'Nodifi',
            ])->recipient()->associate($person)
        );
    }
}
