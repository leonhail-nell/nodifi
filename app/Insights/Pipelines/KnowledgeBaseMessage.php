<?php

declare(strict_types=1);

namespace App\Insights\Pipelines;

use App\Insights\Enums\Role;
use App\Models\Application\InsightsInteractionMessage;

class KnowledgeBaseMessage
{
    public function __construct(
        public Role $role,
        public string $content,
    ) {}

    public static function fromInteractionMessage(InsightsInteractionMessage $message): KnowledgeBaseMessage
    {
        return new KnowledgeBaseMessage(
            role: $message->role,
            content: $message->llm_input ?? $message->content,
        );
    }
}
