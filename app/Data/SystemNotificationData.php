<?php

declare(strict_types=1);

namespace App\Data;

use App\Models\SystemNotification;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class SystemNotificationData extends Data
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $description,
        public readonly string $severity,
        public readonly string $startDate,
        /** @var string[] */
        public readonly array $platforms,
        /** @var string[] */
        public readonly array $crms,
    ) {}

    public static function fromSystemNotification(SystemNotification $notification): self
    {
        return new self(
            id: $notification->id,
            title: $notification->title,
            description: $notification->description,
            severity: $notification->severity->value,
            startDate: $notification->start_date->toIso8601String(),
            platforms: $notification->platforms->map(fn ($platform) => $platform->value)->all(),
            crms: $notification->crms->map(fn ($crm) => $crm->value)->all(),
        );
    }
}
