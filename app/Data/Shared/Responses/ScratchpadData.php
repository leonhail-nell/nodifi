<?php

declare(strict_types=1);

namespace App\Data\Shared\Responses;

use App\Crm\Enums\ScratchpadEntityType;
use App\Data\Data;
use App\Models\Application\Note;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ScratchpadData extends Data
{
    public function __construct(
        public string $id,
        public ScratchpadEntityType $entityType,
        public string $content,
    ) {}

    public static function fromNote(Note $note): self
    {
        return new self(
            id: $note->id,
            entityType: ScratchpadEntityType::from($note->noteable_type ?: ''),
            content: $note->html_content ?: '',
        );
    }
}
