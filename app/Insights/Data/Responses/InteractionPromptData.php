<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Data\Data;
use App\Models\Application\InsightsInteractionPrompt;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class InteractionPromptData extends Data
{
    public function __construct(
        public string $id,
        public string $name,
    ) {}

    public static function fromInteractionPrompt(
        InsightsInteractionPrompt $prompt,
    ): self {
        return new self(
            id: $prompt->id,
            name: $prompt->display_name,
        );
    }
}
