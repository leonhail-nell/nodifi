<?php

declare(strict_types=1);

namespace App\SMS\Controllers\Individual;

use App\Models\Crm\Individual;
use App\SMS\Actions\SendAndSaveSmsMessage;
use App\SMS\Data\Responses\SmsMessageData;
use App\SMS\Requests\CreateIndividualSmsMessageRequest;

final class SendIndividualSmsMessageController
{
    public function __invoke(
        Individual $individual,
        CreateIndividualSmsMessageRequest $request,
        SendAndSaveSmsMessage $sendSmsMessage,
    ) {
        return SmsMessageData::fromSmsMessage(
            $sendSmsMessage->__invoke(
                individual: $individual,
                message: $request->input('message'),
                mobileNumber: $request->input('mobileNumber'),
            )
        );
    }
}
