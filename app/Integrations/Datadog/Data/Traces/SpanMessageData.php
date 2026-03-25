<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Data\Traces;

use App\Integrations\Datadog\Enums\SpanMessageRole;

final class SpanMessageData
{
    public function __construct(
        public readonly SpanMessageRole $role,
        public readonly string $content,
    ) {}

    public static function fromUserPrompt(string $prompt): self
    {
        return new self(
            role: SpanMessageRole::User,
            content: $prompt,
        );
    }

    public static function fromAssistantPrompt(string $prompt): self
    {
        return new self(
            role: SpanMessageRole::Assistant,
            content: $prompt,
        );
    }

    public function toArray(): array
    {
        return [
            'role' => $this->role->value,
            'content' => $this->content,
        ];
    }
}
