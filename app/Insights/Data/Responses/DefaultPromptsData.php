<?php

declare(strict_types=1);

namespace App\Insights\Data\Responses;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class DefaultPromptsData extends Data
{
    public function __construct(
        public string $systemRole,
        public string $taskPrompt,
    ) {}

    public static function fromPrompts(): self
    {
        return new self(
            systemRole: view('prompts.system-message')->render(),
            taskPrompt: view('prompts.default-task-prompt')->render(),
        );
    }
}
