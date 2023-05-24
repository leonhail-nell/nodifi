<?php

declare(strict_types=1);

namespace App\Webhooks\DataTransferObjects;

use App\Events\Application\UpdatedWebhook;
use App\Events\EventLog\Created as EventLogCreated;
use App\Webhooks\ShouldSendWebhooks;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Spatie\DataTransferObject\DataTransferObject;

class Webhook extends DataTransferObject
{
    public string $resourceUrl;

    public string $resourceType;

    public string $resourceId;

    public CarbonImmutable $eventDate;

    public string $eventType;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'eventDate' => Date::now(),
        ]));
    }

    public static function fromEvent(ShouldSendWebhooks $event): ?self
    {
        return match ($event::class) {
            UpdatedWebhook::class => self::fromApplicationUpdated($event),
            EventLogCreated::class => self::fromEventLogCreated($event),
            default => null,
        };
    }

    public static function fromApplicationUpdated(UpdatedWebhook $event): self
    {
        return new static([
            'resourceUrl' => route('api:v1:applications.read', $event->application),
            'resourceType' => 'applications',
            'resourceId' => (string) $event->application->id,
            'eventType' => $event->eventName,
        ]);
    }

    public static function fromEventlogCreated(EventLogCreated $event): self
    {
        return new static([
            'resourceUrl' => route('api:v1:event-logs.read', $event->eventLog->id),
            'resourceType' => 'eventlog',
            'resourceId' => (string) $event->eventLog->id,
            'eventType' => $event->eventLog->event->name,
            'userId' => $event->eventLog->user_id,
        ]);
    }

    public function toArray(): array
    {
        return [
            'action' => $this->eventType,
            'resource' => [
                'id' => $this->resourceId,
                'type' => $this->resourceType,
                'url' => $this->resourceUrl,
            ],
            'date' => $this->eventDate->toJSON(),
        ];
    }
}
