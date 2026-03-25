<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Data\Traces;

use Throwable;

final class SpanErrorData
{
    public function __construct(
        public readonly string $message,
        public readonly string $stack,
        public readonly string $type,
    ) {}

    public static function fromException(
        Throwable $exception,
    ): self {
        return new self(
            message: $exception->getMessage(),
            stack: $exception->getTraceAsString(),
            type: $exception::class,
        );
    }

    public function toArray(): array
    {
        return [
            'message' => $this->message,
            'stack' => $this->stack,
            'type' => $this->type,
        ];
    }
}
