<?php

declare(strict_types=1);

namespace App\SMS;

use App\SMS\Connector\MagicSMSConnector;
use App\SMS\Data\SaloonResponses\SmsMagicStatusData;
use App\SMS\SaloonRequests\SendSMSRequest;
use App\SMS\SaloonRequests\SMSStatusRequest;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class SMS
{
    public function send(string $to, string $message, string $sender = 'Nodifi'): bool
    {
        return $this->sendSync(to: $to, message: $message, sender: $sender)->success();
    }

    public function sendSync(string $to, string $message, string $sender = 'Nodifi'): SmsMagicStatusData
    {
        Log::debug('SMS Queued', [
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

        $response = (new MagicSMSConnector())->sendAndRetry(
            new SMSStatusRequest($smsQueue->id),
            maxAttempts: (int) (Config::get('services.smsmagic.polling_attempts')),
            interval: (int) (Config::get('services.smsmagic.polling_interval')),
            throw: false
        );

        Log::debug('SMS Response', [
            'response' => $response->json(),
            'timed_out' => $response->failed(),
        ]);

        if ($response->failed()) {
            return SmsMagicStatusData::undelivered($smsQueue->id);
        }

        return $response->dto()[0];
    }
}
