<?php

declare(strict_types=1);

namespace App\SMS;

use App\SMS\Connector\MagicSMSConnector;
use App\SMS\Data\SaloonResponses\SmsMagicStatus;
use App\SMS\SaloonRequests\SendSMSRequest;
use App\SMS\SaloonRequests\SMSStatusRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Ramsey\Uuid\Uuid;

class SMSMagic implements SMS
{
    public function __construct(private readonly MagicSMSConnector $connector) {}

    public function send(string $to, string $message, string $sender = 'Nodifi'): bool
    {
        return $this->sendSync(to: $to, message: $message, sender: $sender)->success();
    }

    public function queue(string $to, string $message, string $sender = 'Nodifi'): SmsMagicStatus
    {
        Log::info('SMS Queued', [
            'trace' => $trace = Uuid::uuid4()->toString(),
            'to' => $to,
            'message' => $message,
            'sender' => $sender,
        ]);

        $queueResponse = $this->connector->send(SendSMSRequest::make(
            to: $to,
            message: $message,
            smsSender: $sender
        ));

        if ($queueResponse->failed()) {
            return SmsMagicStatus::invalidMobile();
        }

        return SmsMagicStatus::fromSmsMagicQueue($queueResponse->dto());
    }

    /**
     * Check the status of SMS messages by their IDs.
     *
     * @param  array<int, string>  $ids
     * @return Collection<array-key, \App\SMS\Data\SaloonResponses\SmsMagicStatus>
     */
    public function checkStatus(array $ids): Collection
    {
        $response = $this->connector->send(
            SMSStatusRequest::make($ids)
        );

        Log::info('SMS Response', [
            'response' => $response->json(),
            'timed_out' => $response->failed(),
        ]);

        return $response->dto();
    }

    public function sendSync(string $to, string $message, string $sender = 'Nodifi'): SmsMagicStatus
    {
        $queueResponse = $this->queue(
            to: $to,
            message: $message,
            sender: $sender
        );

        if (is_null($queueResponse->id)) {
            return SmsMagicStatus::invalidMobile();
        }

        $response = $this->connector->send(
            SMSStatusRequest::make([$queueResponse->id])
        );

        Log::info('SMS Response', [
            'response' => $response->json(),
            'timed_out' => $response->failed(),
        ]);

        $statusResponse = $response->dto()->first();

        if ($response->failed() || is_null($statusResponse)) {
            return SmsMagicStatus::undelivered($queueResponse->id);
        }

        return $statusResponse;
    }
}
