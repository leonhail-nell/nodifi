<?php

declare(strict_types=1);

namespace App\SMS\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\SMS\Actions\SendAndSaveSmsMessage;
use App\SMS\Data\Responses\SmsMessageData;
use App\SMS\Requests\CreateSmsMessageRequest;
use Illuminate\Validation\ValidationException;

class SendSmsMessageController
{
    public function __invoke(
        Application $application,
        CreateSmsMessageRequest $request,
        SendAndSaveSmsMessage $sendSmsMessage,
    ) {
        $person = $request->filled('recipientId')
            ? Person::where('id', $request->input('recipientId'))->firstOrFail()
            : null;

        throw_if(
            $person && is_null($person->mobile_phone),
            ValidationException::withMessages(['recipientId' => 'Recipient must have a mobile number.'])
        );

        return SmsMessageData::fromSmsMessage(
            $sendSmsMessage->__invoke(
                application: $application,
                message: $request->input('message'),
                person: $person,
                mobileNumber: $request->input('mobileNumber'),
            )
        );
    }
}
