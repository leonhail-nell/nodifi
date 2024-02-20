<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\NotificationType;
use Spatie\LaravelData\Data;

class NotificationData extends Data
{
    public function __construct(
        public NotificationType $type,
        public string $title,
        public string $message,
    ) {
    }
}
