<?php

declare(strict_types=1);

namespace App\SMS;

use App\SMS\Connector\MagicSMSConnector;
use App\SMS\Data\SaloonResponses\SmsMagicStatusData;
use App\SMS\SaloonRequests\SendSMSRequest;
use App\SMS\SaloonRequests\SMSStatusRequest;
use Illuminate\Support\Facades\Log;

class SMS
{
    public function send(string $to, string $message, string $sender = 'Nodifi'): bool
    {
        return $this->sendSync(to: $to, message: $message, sender: $sender)->success();
    }

    public function sendSync(string $to, string $message, string $sender = 'Nodifi'): SmsMagicStatusData
    {
        Log::info('SMS Queued', [
            'to' => $to,
            'message' => $message,
            'sender' => $sender,
        ]);

        $queueResponse = (new SendSMSRequest(
            to: $to,
            message: $message,
            smsSender: $sender
        ))->send();

        if ($queueResponse->failed()) {
            return SmsMagicStatusData::invalidMobile();
        }

        $smsQueue = $queueResponse->dto();

        $response = (new MagicSMSConnector())->send(
            new SMSStatusRequest($smsQueue->id)
        );

        Log::info('SMS Response', [
            'response' => $response->json(),
            'timed_out' => $response->failed(),
        ]);

        if ($response->failed()) {
            return SmsMagicStatusData::undelivered($smsQueue->id);
        }

        return $response->dto()[0];
    }
}
