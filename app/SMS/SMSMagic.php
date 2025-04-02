<?php

declare(strict_types=1);

namespace App\SMS;

use App\SMS\Connector\MagicSMSConnector;
use App\SMS\Data\SaloonResponses\SmsMagicStatusData;
use App\SMS\SaloonRequests\SendSMSRequest;
use App\SMS\SaloonRequests\SMSStatusRequest;
use Illuminate\Support\Facades\Log;
use Ramsey\Uuid\Uuid;

class SMSMagic implements SMS
{
    public function __construct(private readonly MagicSMSConnector $connector) {}

    public function send(string $to, string $message, string $sender = 'Nodifi'): bool
    {
        return $this->sendSync(to: $to, message: $message, sender: $sender)->success();
    }

    public function sendSync(string $to, string $message, string $sender = 'Nodifi'): SmsMagicStatusData
    {
        Log::info('SMS Queued', [
            'trace' => $trace = Uuid::uuid4()->toString(),
            'to' => $to,
            'message' => $message,
            'sender' => $sender,
        ]);

        $queueResponse = $this->connector->send(new SendSMSRequest(
            to: $to,
            message: $message,
            smsSender: $sender
        ));

        if ($queueResponse->failed()) {
            return SmsMagicStatusData::invalidMobile();
        }

        $smsQueue = $queueResponse->dto();

        $response = $this->connector->send(
            new SMSStatusRequest($smsQueue->id)
        );

        Log::info('SMS Response', [
            'trace' => $trace,
            'response' => $response->json(),
            'timed_out' => $response->failed(),
        ]);

        if ($response->failed()) {
            return SmsMagicStatusData::undelivered($smsQueue->id);
        }

        return $response->dto()[0];
    }
}
