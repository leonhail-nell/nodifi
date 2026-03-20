<?php

declare(strict_types=1);

namespace App\SMS\Actions;

use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\SmsMessage;
use App\Models\Crm\Individual;
use App\SMS\Enums\SmsStatus;
use App\SMS\SMSMagic;
use Illuminate\Support\Str;
use RuntimeException;

class SendAndSaveSmsMessage
{
    public function __construct(
        private SMSMagic $sms,
    ) {}

    public function __invoke(
        string $message,
        ?Application $application = null,
        ?Individual $individual = null,
        ?Person $person = null,
        ?string $mobileNumber = null,
    ): SmsMessage {
        throw_if(
            is_null($application) && is_null($individual),
            new RuntimeException('An application or individual is required.')
        );

        throw_if(
            filled($individual) && filled($person),
            new RuntimeException('A person and individual cannot both be provided.')
        );

        if (filled($individual)) {
            return $this->forIndividual(
                individual: $individual,
                message: $message,
                mobileNumber: $mobileNumber,
            );
        }

        throw_if(
            is_null($application),
            new RuntimeException('An application is required.')
        );

        return $this->forApplication(
            application: $application,
            message: $message,
            person: $person,
            mobileNumber: $mobileNumber,
        );
    }

    private function forApplication(
        Application $application,
        string $message,
        ?Person $person = null,
        ?string $mobileNumber = null,
    ): SmsMessage {
        throw_if(
            filled($person) && ! $person->application?->is($application),
            ApplicationException::personNotAssociated($application),
        );

        throw_if(
            filled($person) && is_null($person->mobile_phone),
            new RuntimeException('Person does not have a mobile phone number.')
        );

        return $this->sendAndSave(
            owner: $application,
            message: $message,
            recipient: $person,
            mobileNumber: $mobileNumber,
        );
    }

    private function forIndividual(
        Individual $individual,
        string $message,
        ?string $mobileNumber = null,
    ): SmsMessage {
        throw_if(
            is_null($mobileNumber),
            new RuntimeException('Individual does not have a phone number.')
        );

        return $this->sendAndSave(
            owner: $individual,
            message: $message,
            recipient: null,
            mobileNumber: $mobileNumber,
        );
    }

    private function sendAndSave(
        Application|Individual $owner,
        string $message,
        Person|Individual|null $recipient = null,
        ?string $mobileNumber = null,
    ): SmsMessage {
        $resolvedMobile = $this->resolveMobileNumber($recipient, $mobileNumber);

        $smsSender = $owner->sms_sender ?: 'Nodifi';

        $smsMagicResponse = $this->sms->queue(
            to: Str::of($resolvedMobile)
                ->toMobileNumber(true)
                ->__toString(),
            message: $message,
            sender: $smsSender,
        );

        return $owner->smsMessages()->forceCreate([
            'message' => $message,
            'mobile_number' => $resolvedMobile,
            'status' => SmsStatus::Sending,
            'delivered_on' => null,
            'sms_from_name' => $smsSender,
            'external_id' => $smsMagicResponse->id,
            'recipient_id' => $recipient instanceof Person ? $recipient->id : null,
        ]);
    }

    private function resolveMobileNumber(Person|Individual|null $recipient, ?string $mobileNumber): string
    {
        return match (true) {
            filled($recipient) => $recipient->routeNotificationForSms(),
            filled($mobileNumber) => $mobileNumber,
            default => throw new RuntimeException('Unable to resolve a mobile number for the SMS recipient.'),
        };
    }
}
